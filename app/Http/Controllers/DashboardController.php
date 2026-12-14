<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\HotspotVoucher;
use App\Models\Invoice;
use App\Models\OltDevice;
use App\Models\OdpDevice;
use App\Models\Pop;
use App\Models\PsbRegistration;
use App\Models\Radacct;
use App\Models\Radpostauth;
use App\Models\Router;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $popCode = $request->query('pop', 'all');
        $selectedPop = $popCode !== 'all' ? Pop::where('code', $popCode)->first() : null;

        $customerQuery = Customer::query();
        $psbQuery = PsbRegistration::query();
        $ticketQuery = Ticket::query();
        $routerQuery = Router::with('pop');
        $popQuery = Pop::query();

        if ($selectedPop) {
            $customerQuery->where('pop_id', $selectedPop->id);
            $psbQuery->where('pop_id', $selectedPop->id);
            $ticketQuery->where('pop_id', $selectedPop->id);
            $routerQuery->where('pop_id', $selectedPop->id);
            $popQuery->where('id', $selectedPop->id);
        }

        $routers = $routerQuery->get();
        $nasIps = $routers->pluck('nas_ip')->all();

        $activeSessionsQuery = Radacct::whereNull('acctstoptime');
        if ($selectedPop) {
            $activeSessionsQuery->whereIn('nasipaddress', $nasIps ?: ['__none__']);
        }

        $totalPelanggan = (clone $customerQuery)->count();
        $pelangganAktif = (clone $customerQuery)->where('status', 'aktif')->count();
        $pelangganTerisolir = (clone $customerQuery)->where('status', 'terisolir')->count();
        $pelangganSuspend = (clone $customerQuery)->where('status', 'suspend')->count();

        $pppoeOnline = (clone $activeSessionsQuery)->where('nasporttype', 'PPPoE')->count();
        $hotspotOnline = (clone $activeSessionsQuery)->where('nasporttype', 'Hotspot')->count();
        $totalOnline = (clone $activeSessionsQuery)->count();

        $antreanPsb = (clone $psbQuery)->where('status', '!=', 'aktif')->count();
        $gangguanTerbuka = (clone $ticketQuery)->where('category', 'gangguan')->where('status', '!=', 'resolved')->count();

        $paidThisMonth = Invoice::where('status', 'paid')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->when($selectedPop, fn ($q) => $q->whereHas('customer', fn ($c) => $c->where('pop_id', $selectedPop->id)))
            ->sum('amount');

        $unpaidQuery = Invoice::whereIn('status', ['unpaid', 'overdue'])
            ->when($selectedPop, fn ($q) => $q->whereHas('customer', fn ($c) => $c->where('pop_id', $selectedPop->id)));
        $unpaidTotal = (clone $unpaidQuery)->sum('amount');
        $overdueCount = (clone $unpaidQuery)->where('status', 'overdue')->count();

        $pops = $popQuery->get();
        $oltCount = OltDevice::when($selectedPop, fn ($q) => $q->where('pop_id', $selectedPop->id))->count();
        $odpCount = OdpDevice::when($selectedPop, fn ($q) => $q->where('pop_id', $selectedPop->id))->count();

        $kpis = [
            'total_pelanggan' => $totalPelanggan,
            'pelanggan_aktif' => $pelangganAktif,
            'pelanggan_terisolir' => $pelangganTerisolir,
            'pelanggan_suspend' => $pelangganSuspend,
            'pppoe_online' => $pppoeOnline,
            'hotspot_online' => $hotspotOnline,
            'total_online' => $totalOnline,
            'antrean_psb' => $antreanPsb,
            'gangguan_terbuka' => $gangguanTerbuka,
            'pendapatan_bulan_ini' => $this->formatCompactIdr((int) $paidThisMonth),
            'tagihan_belum_lunas' => $this->formatCompactIdr((int) $unpaidTotal),
            'overdue_count' => $overdueCount,
            'total_pop' => $pops->count(),
            'infrastruktur' => number_format((float) ($pops->avg('uptime_percent') ?? 99.5), 1, ',', '.') . '%',
            'olt_odp_summary' => "{$oltCount} OLT · {$odpCount} ODP",
            'hotspot_voucher_aktif' => HotspotVoucher::where('status', 'active')->count(),
        ];

        // Live PPPoE Sessions
        $liveSessions = (clone $activeSessionsQuery)
            ->latest('acctstarttime')
            ->limit(10)
            ->get();

        // Grafik Pendapatan & Pertumbuhan Pelanggan 6 Bulan Terakhir
        $chartLabels = [];
        $chartRevenue = [];
        $chartCustomers = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $chartLabels[] = $m->locale('id')->translatedFormat('M Y');
            $rev = Invoice::where('status', 'paid')
                ->whereYear('paid_at', $m->year)
                ->whereMonth('paid_at', $m->month)
                ->sum('amount');
            $chartRevenue[] = round($rev / 1_000_000, 2);
            $custCount = Customer::whereDate('created_at', '<=', $m->endOfMonth()->toDateString())->count();
            $chartCustomers[] = $custCount;
        }

        // Router Status + Active Sessions
        $routersWithSessions = $routers->map(function (Router $router) {
            $router->active_sessions_count = Radacct::where('nasipaddress', $router->nas_ip)
                ->whereNull('acctstoptime')
                ->count();
            return $router;
        });

        $recentAuthLogs = Radpostauth::latest('authdate')->limit(5)->get();
        $recentTickets = (clone $ticketQuery)->with('pop')->latest()->limit(4)->get();

        return view('dashboard', [
            'pageTitle' => 'Dasbor NOC & Billing',
            'selectedPop' => $selectedPop,
            'popCode' => $popCode,
            'kpis' => $kpis,
            'liveSessions' => $liveSessions,
            'chartLabels' => $chartLabels,
            'chartRevenue' => $chartRevenue,
            'chartCustomers' => $chartCustomers,
            'routersWithSessions' => $routersWithSessions,
            'recentAuthLogs' => $recentAuthLogs,
            'recentTickets' => $recentTickets,
            'operator' => auth()->user(),
        ]);
    }

    protected function formatCompactIdr(int $amount): string
    {
        if ($amount >= 1_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000, 1, ',', '.') . ' jt';
        }
        if ($amount >= 1_000) {
            return 'Rp ' . number_format($amount / 1_000, 0, ',', '.') . ' rb';
        }
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
