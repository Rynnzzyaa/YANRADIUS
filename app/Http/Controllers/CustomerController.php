<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\OdpDevice;
use App\Models\OltDevice;
use App\Models\Package;
use App\Models\Pop;
use App\Models\Radacct;
use App\Services\BillingService;
use App\Services\RadiusService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(
        protected RadiusService $radiusService,
        protected BillingService $billingService
    ) {}

    public function index(Request $request)
    {
        $popCode = $request->query('pop', 'all');
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $customers = Customer::with(['pop', 'package', 'olt', 'odp'])
            ->when($popCode !== 'all', fn ($q) => $q->whereHas('pop', fn ($p) => $p->where('code', $popCode)))
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('customer_code', 'like', "%{$search}%")
                        ->orWhere('ont_sn', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $onlineSessions = Radacct::whereNull('acctstoptime')
            ->pluck('framedipaddress', 'username')
            ->toArray();

        return view('customers.index', [
            'pageTitle' => 'Manajemen Pelanggan & Perangkat',
            'customers' => $customers,
            'onlineSessions' => $onlineSessions,
            'pops' => Pop::orderBy('name')->get(),
            'packages' => Package::where('type', 'pppoe')->where('is_isolir_profile', false)->where('is_active', true)->orderBy('price')->get(),
            'olts' => OltDevice::orderBy('name')->get(),
            'odps' => OdpDevice::orderBy('name')->get(),
            'popCode' => $popCode,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:32'],
            'address' => ['nullable', 'string', 'max:500'],
            'pop_id' => ['required', 'exists:pops,id'],
            'package_id' => ['required', 'exists:packages,id'],
            'olt_device_id' => ['nullable', 'exists:olt_devices,id'],
            'odp_device_id' => ['nullable', 'exists:odp_devices,id'],
            'billing_scheme' => ['required', 'in:prabayar_fixed,prabayar_cycle'],
            'billing_day' => ['required', 'integer', 'min:1', 'max:28'],
            'username' => ['required', 'string', 'max:64', 'unique:customers,username'],
            'password' => ['required', 'string', 'min:4', 'max:64'],
            'static_ip' => ['nullable', 'ip'],
            'ont_sn' => ['nullable', 'string', 'max:64'],
            'status' => ['required', 'in:aktif,terisolir,suspend'],
        ]);

        $nextNumber = (Customer::max('id') ?? 1000) + 1001;
        $data['customer_code'] = 'CUS-' . $nextNumber;
        $data['service_type'] = 'pppoe';
        $data['activated_at'] = now();

        $customer = Customer::create($data);
        $this->radiusService->syncCustomer($customer);

        return redirect()->route('customers.show', $customer)
            ->with('success', "Pelanggan {$customer->name} ditambahkan & disinkronkan ke FreeRADIUS.");
    }

    public function show(Customer $customer)
    {
        $customer->load(['pop', 'package', 'olt', 'odp', 'invoices.package', 'payments']);

        $activeSession = Radacct::where('username', $customer->username)
            ->whereNull('acctstoptime')
            ->latest('acctstarttime')
            ->first();

        $trafficHistory = Radacct::where('username', $customer->username)
            ->latest('acctstarttime')
            ->limit(12)
            ->get();

        $monthlyUsage = Radacct::where('username', $customer->username)
            ->whereMonth('acctstarttime', now()->month)
            ->whereYear('acctstarttime', now()->year)
            ->selectRaw('COALESCE(SUM(acctinputoctets),0) as total_up, COALESCE(SUM(acctoutputoctets),0) as total_down')
            ->first();

        $latestInvoice = $customer->invoices->sortByDesc('id')->first();
        $waMessage = $this->billingService->renderWhatsappMessage(
            $customer->status === 'terisolir' ? 'isolated_notice' : 'invoice_created',
            $customer,
            $latestInvoice
        );

        return view('customers.show', [
            'pageTitle' => 'Detail Pelanggan — ' . $customer->name,
            'customer' => $customer,
            'activeSession' => $activeSession,
            'trafficHistory' => $trafficHistory,
            'monthlyUsage' => $monthlyUsage,
            'packages' => Package::where('type', 'pppoe')->where('is_isolir_profile', false)->where('is_active', true)->orderBy('price')->get(),
            'waUrl' => $customer->whatsappUrl($waMessage),
        ]);
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'package_id' => ['required', 'exists:packages,id'],
            'status' => ['required', 'in:aktif,terisolir,suspend,berhenti'],
            'static_ip' => ['nullable', 'ip'],
            'password' => ['required', 'string', 'min:4', 'max:64'],
            'ont_sn' => ['nullable', 'string', 'max:64'],
            'pon_port' => ['nullable', 'string', 'max:32'],
            'vlan_id' => ['nullable', 'string', 'max:16'],
        ]);

        $planChanged = (int) $customer->package_id !== (int) $data['package_id'];
        $statusChanged = $customer->status !== $data['status'];

        $customer->update($data);
        $this->radiusService->syncCustomer($customer);

        $coaMsg = '';
        if ($planChanged || $statusChanged) {
            $coa = $this->radiusService->disconnectUser($customer->username);
            $coaMsg = ' ' . $coa['message'];
        }

        return back()->with('success', "Data pelanggan & profil FreeRADIUS diperbarui.{$coaMsg}");
    }

    public function toggleIsolir(Customer $customer)
    {
        if ($customer->status === 'terisolir') {
            $customer->update(['status' => 'aktif', 'suspended_at' => null]);
            $label = 'diaktifkan kembali';
        } else {
            $customer->update(['status' => 'terisolir', 'suspended_at' => now()]);
            $label = 'dipindahkan ke group ISOLIR';
        }

        $this->radiusService->syncCustomer($customer);
        $coa = $this->radiusService->disconnectUser($customer->username);

        return back()->with('success', "User {$customer->username} {$label}. {$coa['message']}");
    }

    public function disconnect(Customer $customer)
    {
        $coa = $this->radiusService->disconnectUser($customer->username);
        return back()->with($coa['ok'] ? 'success' : 'error', $coa['message']);
    }

    public function destroy(Customer $customer)
    {
        $username = $customer->username;
        $this->radiusService->removeUsername($username);
        $this->radiusService->disconnectUser($username);
        $customer->delete();

        return redirect()->route('customers.index')->with('success', "Pelanggan {$username} dihapus beserta entri FreeRADIUS.");
    }
}
