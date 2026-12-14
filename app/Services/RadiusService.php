<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\HotspotVoucher;
use App\Models\Nas;
use App\Models\Package;
use App\Models\Radacct;
use App\Models\Radcheck;
use App\Models\Radgroupreply;
use App\Models\Radreply;
use App\Models\Radusergroup;
use App\Models\Router;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RadiusService
{
    /**
     * Sinkronkan paket layanan atau profil isolir ke tabel `radgroupreply` FreeRADIUS.
     */
    public function syncPackage(Package $package): void
    {
        DB::transaction(function () use ($package) {
            Radgroupreply::where('groupname', $package->mikrotik_group)->delete();

            $rows = [
                [
                    'groupname' => $package->mikrotik_group,
                    'attribute' => 'Mikrotik-Rate-Limit',
                    'op' => '=',
                    'value' => $package->radiusRateLimitValue(),
                ],
            ];

            if ($package->ip_pool) {
                $rows[] = [
                    'groupname' => $package->mikrotik_group,
                    'attribute' => 'Framed-Pool',
                    'op' => '=',
                    'value' => $package->ip_pool,
                ];
            }

            if ($package->session_timeout) {
                $rows[] = [
                    'groupname' => $package->mikrotik_group,
                    'attribute' => 'Session-Timeout',
                    'op' => '=',
                    'value' => (string) $package->session_timeout,
                ];
            }

            if ($package->is_isolir_profile) {
                $rows[] = [
                    'groupname' => $package->mikrotik_group,
                    'attribute' => 'Mikrotik-Address-List',
                    'op' => '=',
                    'value' => 'ISOLIR',
                ];
                if ($package->isolir_redirect_url) {
                    $rows[] = [
                        'groupname' => $package->mikrotik_group,
                        'attribute' => 'WISPr-Redirection-URL',
                        'op' => '=',
                        'value' => $package->isolir_redirect_url,
                    ];
                }
            }

            Radgroupreply::insert($rows);
        });
    }

    /**
     * Auto-Sync Pelanggan ke FreeRADIUS (`radcheck`, `radreply`, `radusergroup`).
     */
    public function syncCustomer(Customer $customer): void
    {
        $customer->loadMissing('package');

        DB::transaction(function () use ($customer) {
            Radcheck::where('username', $customer->username)->delete();
            Radreply::where('username', $customer->username)->delete();
            Radusergroup::where('username', $customer->username)->delete();

            if (in_array($customer->status, ['suspend', 'berhenti'], true)) {
                return;
            }

            Radcheck::create([
                'username' => $customer->username,
                'attribute' => 'Cleartext-Password',
                'op' => ':=',
                'value' => $customer->password,
            ]);

            $isolirPkg = Package::where('is_isolir_profile', true)->first();
            $isolirGroup = $isolirPkg?->mikrotik_group ?: config('radius.isolir_group', 'ISOLIR');

            $groupName = $customer->status === 'terisolir'
                ? $isolirGroup
                : $customer->package->mikrotik_group;

            Radusergroup::create([
                'username' => $customer->username,
                'groupname' => $groupName,
                'priority' => 1,
            ]);

            if ($customer->status === 'aktif' && $customer->static_ip) {
                Radreply::create([
                    'username' => $customer->username,
                    'attribute' => 'Framed-IP-Address',
                    'op' => '=',
                    'value' => $customer->static_ip,
                ]);
            }
        });
    }

    /**
     * Sinkronkan voucher hotspot ke FreeRADIUS.
     */
    public function syncVoucher(HotspotVoucher $voucher): void
    {
        $voucher->loadMissing('package');

        DB::transaction(function () use ($voucher) {
            Radcheck::where('username', $voucher->code)->delete();
            Radreply::where('username', $voucher->code)->delete();
            Radusergroup::where('username', $voucher->code)->delete();

            if (in_array($voucher->status, ['expired', 'disabled'], true)) {
                return;
            }

            Radcheck::create([
                'username' => $voucher->code,
                'attribute' => 'Cleartext-Password',
                'op' => ':=',
                'value' => $voucher->password,
            ]);

            Radusergroup::create([
                'username' => $voucher->code,
                'groupname' => $voucher->package->mikrotik_group,
                'priority' => 1,
            ]);
        });
    }

    public function removeUsername(string $username): void
    {
        DB::transaction(function () use ($username) {
            Radcheck::where('username', $username)->delete();
            Radreply::where('username', $username)->delete();
            Radusergroup::where('username', $username)->delete();
        });
    }

    /**
     * Sinkronkan entri `routers` ke tabel standar FreeRADIUS `nas`.
     */
    public function syncRouterToNas(Router $router): void
    {
        Nas::updateOrCreate(
            ['nasname' => $router->nas_ip],
            [
                'shortname' => $router->name,
                'type' => 'mikrotik',
                'ports' => 1812,
                'secret' => $router->radius_secret,
                'description' => $router->description ?: 'MikroTik RADIUS Client',
            ]
        );
    }

    public function removeRouterFromNas(string $nasIp): void
    {
        Nas::where('nasname', $nasIp)->delete();
    }

    /**
     * Uji konektivitas TCP ke API/SSH Router MikroTik.
     *
     * @return array{ok: bool, message: string, latency_ms: int}
     */
    public function testRouterConnection(Router $router): array
    {
        $start = microtime(true);
        $errno = 0;
        $errstr = '';

        $fp = @fsockopen($router->nas_ip, (int) $router->api_port, $errno, $errstr, 2);
        $latency = (int) round((microtime(true) - $start) * 1000);

        if ($fp) {
            fclose($fp);
            $router->update([
                'status' => 'normal',
                'auth_latency_ms' => max(1, $latency),
                'last_test_status' => "Terhubung ke API port {$router->api_port} ({$latency} ms)",
                'last_tested_at' => now(),
            ]);

            return ['ok' => true, 'message' => "Koneksi ke {$router->name} ({$router->nas_ip}:{$router->api_port}) berhasil ({$latency} ms).", 'latency_ms' => $latency];
        }

        $router->update([
            'last_test_status' => "Gagal koneksi port {$router->api_port}: {$errstr}",
            'last_tested_at' => now(),
        ]);

        return ['ok' => false, 'message' => "Tidak dapat menjangkau {$router->nas_ip}:{$router->api_port} ({$errstr}).", 'latency_ms' => $latency];
    }

    /**
     * Kirim Packet of Disconnect (POD / CoA Code 40) ke MikroTik NAS.
     * Mendukung `radclient` (Linux/Docker) atau pure PHP UDP RFC 5176 (Windows/Laragon).
     *
     * @return array{ok: bool, simulated: bool, message: string}
     */
    public function disconnectUser(string $username, ?string $nasIp = null, ?string $sessionId = null): array
    {
        $activeSession = Radacct::where('username', $username)
            ->whereNull('acctstoptime')
            ->latest('acctstarttime')
            ->first();

        $targetIp = $nasIp ?? $activeSession?->nasipaddress;
        $targetSessionId = $sessionId ?? $activeSession?->acctsessionid;

        if (!$targetIp) {
            return [
                'ok' => true,
                'simulated' => true,
                'message' => "Tidak ada sesi PPPoE/Hotspot aktif untuk {$username}; database FreeRADIUS telah disinkronkan.",
            ];
        }

        $router = Router::where('nas_ip', $targetIp)->first();
        $secret = $router?->radius_secret ?: config('radius.default_secret');
        $port = $router?->coa_port ?: config('radius.coa_port', 3799);

        if (config('radius.simulate_coa', true)) {
            Log::info("[RADIUS POD Simulasi] Disconnect-Request -> {$targetIp}:{$port} user={$username}", [
                'session_id' => $targetSessionId,
            ]);

            if ($activeSession) {
                $activeSession->acctstoptime = now();
                $activeSession->acctterminatecause = 'Admin-Reset';
                $activeSession->save();
            }

            return [
                'ok' => true,
                'simulated' => true,
                'message' => "POD/Disconnect disimulasikan ke {$targetIp}:{$port} untuk {$username} (sesi `radacct` ditutup).",
            ];
        }

        if (config('radius.use_radclient', false) && config('radius.radclient_bin')) {
            return $this->sendViaRadclient($targetIp, $port, $secret, $username, $targetSessionId);
        }

        return $this->sendDisconnectUdpPacket($targetIp, $port, $secret, $username, $targetSessionId);
    }

    protected function sendViaRadclient(string $ip, int $port, string $secret, string $username, ?string $sessionId): array
    {
        $bin = escapeshellcmd((string) config('radius.radclient_bin'));
        $payload = "User-Name = \"{$username}\"\n";
        if ($sessionId) {
            $payload .= "Acct-Session-Id = \"{$sessionId}\"\n";
        }

        $descriptors = [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
        $proc = @proc_open("{$bin} -x {$ip}:{$port} disconnect " . escapeshellarg($secret), $descriptors, $pipes);

        if (!is_resource($proc)) {
            return ['ok' => false, 'simulated' => false, 'message' => 'Gagal menjalankan binary radclient.'];
        }

        fwrite($pipes[0], $payload);
        fclose($pipes[0]);
        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exit = proc_close($proc);

        return [
            'ok' => $exit === 0,
            'simulated' => false,
            'message' => $exit === 0
                ? "radclient Disconnect-ACK dari {$ip}:{$port} untuk {$username}."
                : trim("radclient error: {$stderr} {$stdout}"),
        ];
    }

    protected function sendDisconnectUdpPacket(string $ip, int $port, string $secret, string $username, ?string $sessionId = null): array
    {
        $attributes = $this->encodeAttribute(1, $username);
        if ($sessionId) {
            $attributes .= $this->encodeAttribute(44, $sessionId);
        }

        $code = 40; // Disconnect-Request RFC 5176
        $identifier = random_int(0, 255);
        $length = 20 + strlen($attributes);
        $headerPrefix = pack('CCn', $code, $identifier, $length);
        $authenticator = md5($headerPrefix . str_repeat("\x00", 16) . $attributes . $secret, true);
        $packet = $headerPrefix . $authenticator . $attributes;

        $timeout = (int) config('radius.coa_timeout', 3);
        $errno = 0;
        $errstr = '';

        $socket = @stream_socket_client("udp://{$ip}:{$port}", $errno, $errstr, $timeout);
        if (!$socket) {
            return ['ok' => false, 'simulated' => false, 'message' => "Gagal koneksi UDP ke {$ip}:{$port} ({$errstr})."];
        }

        stream_set_timeout($socket, $timeout);
        fwrite($socket, $packet);
        $response = fread($socket, 1024);
        fclose($socket);

        if (!$response || strlen($response) < 4) {
            return ['ok' => false, 'simulated' => false, 'message' => "Timeout menunggu balasan Disconnect-ACK dari {$ip}:{$port}."];
        }

        $respCode = ord($response[0]);
        return [
            'ok' => $respCode === 41,
            'simulated' => false,
            'message' => $respCode === 41
                ? "Disconnect-ACK diterima dari {$ip}:{$port} untuk {$username}."
                : "NAS {$ip}:{$port} merespons dengan code {$respCode}.",
        ];
    }

    protected function encodeAttribute(int $type, string $value): string
    {
        return chr($type) . chr(2 + strlen($value)) . $value;
    }
}
