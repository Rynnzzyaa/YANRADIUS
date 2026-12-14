<?php

namespace App\Http\Controllers;

use App\Models\OdpDevice;
use App\Models\OltDevice;
use App\Models\Pop;
use App\Models\Router;
use App\Services\RadiusService;
use Illuminate\Http\Request;

class InfrastructureController extends Controller
{
    public function __construct(protected RadiusService $radiusService) {}

    public function index()
    {
        return view('infrastructure.index', [
            'pageTitle' => 'Router NAS, OLT & Master ODP',
            'routers' => Router::with('pop')->orderBy('id')->get(),
            'olts' => OltDevice::with('pop')->orderBy('id')->get(),
            'odps' => OdpDevice::with(['pop', 'olt'])->orderBy('name')->get(),
            'pops' => Pop::orderBy('name')->get(),
        ]);
    }

    public function storePop(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:pops,code'],
            'name' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
        ]);

        $data['code'] = strtoupper($data['code']);
        Pop::create($data);

        return back()->with('success', "POP {$data['name']} ({$data['code']}) ditambahkan.");
    }

    public function storeRouter(Request $request)
    {
        $data = $request->validate([
            'pop_id' => ['required', 'exists:pops,id'],
            'name' => ['required', 'string', 'max:64'],
            'nas_ip' => ['required', 'string', 'max:64', 'unique:routers,nas_ip'],
            'radius_secret' => ['required', 'string', 'max:64'],
            'api_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'ssh_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'coa_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'description' => ['nullable', 'string', 'max:200'],
        ]);

        $router = Router::create($data);
        $this->radiusService->syncRouterToNas($router);

        return back()->with('success', "Router {$router->name} ({$router->nas_ip}) disimpan & disinkronkan ke tabel `nas` FreeRADIUS.");
    }

    public function testRouter(Router $router)
    {
        $res = $this->radiusService->testRouterConnection($router);
        return back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function destroyRouter(Router $router)
    {
        $this->radiusService->removeRouterFromNas($router->nas_ip);
        $router->delete();
        return back()->with('success', 'Router NAS dihapus dari aplikasi dan tabel `nas` FreeRADIUS.');
    }

    public function storeOlt(Request $request)
    {
        $data = $request->validate([
            'pop_id' => ['required', 'exists:pops,id'],
            'name' => ['required', 'string', 'max:64'],
            'vendor' => ['required', 'string', 'max:64'],
            'ip_address' => ['required', 'ip'],
            'pon_ports' => ['required', 'integer', 'min:1', 'max:128'],
            'uplink_router' => ['nullable', 'string', 'max:64'],
        ]);

        OltDevice::create($data);
        return back()->with('success', "OLT {$data['name']} berhasil ditambahkan.");
    }

    public function storeOdp(Request $request)
    {
        $data = $request->validate([
            'pop_id' => ['required', 'exists:pops,id'],
            'olt_device_id' => ['nullable', 'exists:olt_devices,id'],
            'name' => ['required', 'string', 'max:64', 'unique:odp_devices,name'],
            'pon_port' => ['nullable', 'string', 'max:32'],
            'capacity_ports' => ['required', 'integer', 'min:2', 'max:64'],
            'used_ports' => ['required', 'integer', 'min:0'],
            'coordinates' => ['nullable', 'string', 'max:80'],
            'area_notes' => ['nullable', 'string', 'max:160'],
        ]);

        OdpDevice::create($data);
        return back()->with('success', "ODP {$data['name']} berhasil ditambahkan ke master infrastruktur.");
    }

    public function destroyOdp(OdpDevice $odp)
    {
        $odp->delete();
        return back()->with('success', 'ODP dihapus.');
    }
}
