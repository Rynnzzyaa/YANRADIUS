<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Services\RadiusService;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function __construct(protected RadiusService $radiusService) {}

    public function index()
    {
        $packages = Package::withCount(['customers', 'vouchers'])
            ->orderBy('is_isolir_profile')
            ->orderBy('type')
            ->orderBy('price')
            ->get();

        return view('packages.index', [
            'pageTitle' => 'Paket Layanan & Profil RADIUS (radgroupreply)',
            'packages' => $packages,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:packages,code'],
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:pppoe,hotspot'],
            'price' => ['required', 'integer', 'min:0'],
            'include_ppn' => ['nullable', 'boolean'],
            'ppn_percent' => ['required', 'numeric', 'min:0', 'max:30'],
            'rate_limit' => ['required', 'string', 'max:64'],
            'burst_limit' => ['nullable', 'string', 'max:64'],
            'priority' => ['required', 'integer', 'min:1', 'max:8'],
            'ip_pool' => ['nullable', 'string', 'max:64'],
            'validity_days' => ['required', 'integer', 'min:1', 'max:365'],
            'session_timeout' => ['nullable', 'integer', 'min:60'],
            'mikrotik_group' => ['required', 'string', 'max:64', 'unique:packages,mikrotik_group'],
            'is_isolir_profile' => ['nullable', 'boolean'],
            'isolir_redirect_url' => ['nullable', 'url', 'max:255'],
        ]);

        $data['include_ppn'] = $request->boolean('include_ppn');
        $data['is_isolir_profile'] = $request->boolean('is_isolir_profile');
        $data['is_active'] = true;

        $package = Package::create($data);
        $this->radiusService->syncPackage($package);

        return redirect()->route('packages.index')
            ->with('success', "Paket {$package->name} ditambahkan & disinkronkan ke radgroupreply ({$package->mikrotik_group}).");
    }

    public function update(Request $request, Package $package)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'price' => ['required', 'integer', 'min:0'],
            'rate_limit' => ['required', 'string', 'max:64'],
            'burst_limit' => ['nullable', 'string', 'max:64'],
            'priority' => ['required', 'integer', 'min:1', 'max:8'],
            'ip_pool' => ['nullable', 'string', 'max:64'],
            'isolir_redirect_url' => ['nullable', 'url', 'max:255'],
        ]);

        $data['include_ppn'] = $request->boolean('include_ppn');
        $package->update($data);
        $this->radiusService->syncPackage($package);

        return back()->with('success', "Profil {$package->mikrotik_group} diperbarui & disinkronkan ke radgroupreply.");
    }

    public function destroy(Package $package)
    {
        if ($package->is_isolir_profile) {
            return back()->with('error', 'Profil Isolir utama tidak boleh dihapus.');
        }

        if ($package->customers()->exists() || $package->vouchers()->exists()) {
            return back()->with('error', 'Paket masih digunakan pelanggan atau voucher.');
        }

        $package->delete();
        return back()->with('success', 'Paket layanan dihapus.');
    }
}
