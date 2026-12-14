<?php

namespace App\Http\Controllers;

use App\Models\HotspotVoucher;
use App\Models\Package;
use App\Models\Pop;
use App\Services\RadiusService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HotspotController extends Controller
{
    public function __construct(protected RadiusService $radiusService) {}

    public function index(Request $request)
    {
        $batch = $request->query('batch', 'all');
        $status = $request->query('status', 'all');

        $vouchers = HotspotVoucher::with(['package', 'pop'])
            ->when($batch !== 'all', fn ($q) => $q->where('batch_code', $batch))
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        $batches = HotspotVoucher::select('batch_code')
            ->distinct()
            ->orderByDesc('batch_code')
            ->pluck('batch_code');

        return view('hotspot.index', [
            'pageTitle' => 'Hotspot & Generator Voucher',
            'vouchers' => $vouchers,
            'batches' => $batches,
            'packages' => Package::where('type', 'hotspot')->where('is_active', true)->orderBy('price')->get(),
            'pops' => Pop::orderBy('name')->get(),
            'selectedBatch' => $batch,
            'selectedStatus' => $status,
        ]);
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'package_id' => ['required', 'exists:packages,id'],
            'pop_id' => ['required', 'exists:pops,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'prefix' => ['required', 'string', 'max:6'],
            'reseller_name' => ['nullable', 'string', 'max:80'],
        ]);

        $pkg = Package::findOrFail($data['package_id']);
        $batchCode = 'BCH-' . now()->format('ymdHi');
        $prefix = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $data['prefix'])) ?: 'NL';

        for ($i = 0; $i < $data['quantity']; $i++) {
            do {
                $rand = strtoupper(Str::random(6));
                $code = "{$prefix}-{$rand}";
            } while (HotspotVoucher::where('code', $code)->exists());

            $voucher = HotspotVoucher::create([
                'batch_code' => $batchCode,
                'code' => $code,
                'password' => $rand,
                'package_id' => $pkg->id,
                'pop_id' => $data['pop_id'],
                'price' => $pkg->totalWithPpn(),
                'status' => 'unused',
                'reseller_name' => $data['reseller_name'] ?: 'Counter Pusat',
            ]);

            $this->radiusService->syncVoucher($voucher);
        }

        return redirect()->route('hotspot.index', ['batch' => $batchCode])
            ->with('success', "{$data['quantity']} voucher batch {$batchCode} dibuat & disinkronkan ke FreeRADIUS.");
    }

    public function printBatch(string $batch)
    {
        $vouchers = HotspotVoucher::with(['package', 'pop'])->where('batch_code', $batch)->orderBy('id')->get();
        abort_if($vouchers->isEmpty(), 404, 'Batch voucher tidak ditemukan.');

        return view('hotspot.print', ['batch' => $batch, 'vouchers' => $vouchers]);
    }

    public function toggle(HotspotVoucher $voucher)
    {
        $newStatus = $voucher->status === 'disabled' ? 'unused' : 'disabled';
        $voucher->update(['status' => $newStatus]);
        $this->radiusService->syncVoucher($voucher);

        if ($newStatus === 'disabled') {
            $this->radiusService->disconnectUser($voucher->code);
        }

        return back()->with('success', "Voucher {$voucher->code} sekarang {$newStatus}.");
    }
}
