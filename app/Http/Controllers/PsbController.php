<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\OdpDevice;
use App\Models\OltDevice;
use App\Models\Package;
use App\Models\Pop;
use App\Models\PsbRegistration;
use App\Services\BillingService;
use App\Services\RadiusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PsbController extends Controller
{
    public function __construct(
        protected RadiusService $radiusService,
        protected BillingService $billingService
    ) {}

    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $registrations = PsbRegistration::with(['pop', 'package', 'customer'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        return view('psb.index', [
            'pageTitle' => 'Manajemen PSB (Pasang Baru)',
            'registrations' => $registrations,
            'pops' => Pop::orderBy('name')->get(),
            'packages' => Package::where('type', 'pppoe')->where('is_isolir_profile', false)->where('is_active', true)->orderBy('price')->get(),
            'olts' => OltDevice::with('pop')->orderBy('name')->get(),
            'odps' => OdpDevice::with('olt')->orderBy('name')->get(),
            'status' => $status,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'nik' => ['nullable', 'string', 'max:32'],
            'whatsapp' => ['required', 'string', 'max:32'],
            'address' => ['required', 'string', 'max:500'],
            'rt_rw' => ['nullable', 'string', 'max:20'],
            'village_district' => ['nullable', 'string', 'max:120'],
            'coordinates' => ['nullable', 'string', 'max:120'],
            'maps_link' => ['nullable', 'string', 'max:255'],
            'pop_id' => ['required', 'exists:pops,id'],
            'package_id' => ['required', 'exists:packages,id'],
            'billing_scheme' => ['required', 'in:prabayar_fixed,prabayar_cycle'],
            'billing_day' => ['required', 'integer', 'min:1', 'max:28'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $data['registration_code'] = 'PSB-' . now()->format('ymd') . str_pad((string) random_int(10, 99), 2, '0', STR_PAD_LEFT);
        $data['status'] = 'prospek';

        $psb = PsbRegistration::create($data);

        return redirect()->route('psb.index')
            ->with('success', "Registrasi PSB {$psb->registration_code} atas nama {$psb->full_name} berhasil ditambahkan.");
    }

    public function updateStage(Request $request, PsbRegistration $psb)
    {
        $data = $request->validate([
            'status' => ['required', 'in:prospek,survei,instalasi,aktivasi_noc,aktif'],
            'technician_name' => ['nullable', 'string', 'max:80'],
            'survey_date' => ['nullable', 'date'],
        ]);

        $psb->update($data);

        return back()->with('success', "Status PSB {$psb->registration_code} diperbarui menjadi " . strtoupper(str_replace('_', ' ', $data['status'])) . '.');
    }

    /**
     * One-Click Provisioning NOC: buat Customer, isi ODP/OLT, sync FreeRADIUS, & terbitkan invoice pertama.
     */
    public function activate(Request $request, PsbRegistration $psb)
    {
        if ($psb->status === 'aktif' && $psb->customer_id) {
            return back()->with('error', 'PSB ini sudah diaktivasi sebelumnya.');
        }

        $data = $request->validate([
            'username' => ['required', 'string', 'max:64', 'unique:customers,username'],
            'password' => ['required', 'string', 'min:4', 'max:64'],
            'olt_device_id' => ['nullable', 'exists:olt_devices,id'],
            'odp_device_id' => ['nullable', 'exists:odp_devices,id'],
            'pon_port' => ['nullable', 'string', 'max:32'],
            'vlan_id' => ['nullable', 'string', 'max:16'],
            'ont_sn' => ['required', 'string', 'max:64'],
            'mac_address' => ['nullable', 'string', 'max:32'],
            'static_ip' => ['nullable', 'ip'],
        ]);

        $result = DB::transaction(function () use ($psb, $data) {
            $nextNumber = (Customer::max('id') ?? 1000) + 1001;

            $customer = Customer::create([
                'customer_code' => 'CUS-' . $nextNumber,
                'name' => $psb->full_name,
                'nik' => $psb->nik,
                'phone' => $psb->whatsapp,
                'address' => $psb->address,
                'rt_rw' => $psb->rt_rw,
                'village_district' => $psb->village_district,
                'coordinates' => $psb->coordinates,
                'pop_id' => $psb->pop_id,
                'package_id' => $psb->package_id,
                'olt_device_id' => $data['olt_device_id'] ?? null,
                'odp_device_id' => $data['odp_device_id'] ?? null,
                'service_type' => 'pppoe',
                'billing_scheme' => $psb->billing_scheme,
                'billing_day' => $psb->billing_day,
                'username' => $data['username'],
                'password' => $data['password'],
                'static_ip' => $data['static_ip'] ?? null,
                'status' => 'aktif',
                'ont_sn' => $data['ont_sn'],
                'mac_address' => $data['mac_address'] ?? null,
                'pon_port' => $data['pon_port'] ?? null,
                'vlan_id' => $data['vlan_id'] ?? null,
                'signal_dbm' => '-18.5 dBm',
                'activated_at' => now(),
            ]);

            if (!empty($data['odp_device_id'])) {
                OdpDevice::where('id', $data['odp_device_id'])->increment('used_ports');
            }

            $this->radiusService->syncCustomer($customer);
            $invoice = $this->billingService->createInitialInvoice($customer);

            $psb->update([
                'status' => 'aktif',
                'customer_id' => $customer->id,
            ]);

            return compact('customer', 'invoice');
        });

        return redirect()->route('customers.show', $result['customer'])
            ->with('success', "Aktivasi NOC berhasil! Akun {$result['customer']->username} aktif di FreeRADIUS dan invoice {$result['invoice']->invoice_number} diterbitkan.");
    }
}
