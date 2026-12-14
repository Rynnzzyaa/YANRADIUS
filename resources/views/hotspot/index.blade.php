@extends('layouts.app')

@section('content')
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h2 class="text-xl font-bold text-slate-900 dark:text-white">Hotspot &amp; Generator Voucher</h2>
      <p class="text-xs text-slate-500 dark:text-slate-400">Generate voucher hotspot massal ke tabel FreeRADIUS (<code>radcheck</code> &amp; <code>radusergroup</code>) dan cetak siap edar.</p>
    </div>
    @if($selectedBatch !== 'all')
      <a href="{{ route('hotspot.print', $selectedBatch) }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800 dark:bg-amber-400 dark:text-slate-950">
        Cetak Batch {{ $selectedBatch }}
      </a>
    @endif
  </div>

  <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <h3 class="mb-3 text-sm font-semibold text-slate-900 dark:text-white">Generate Batch Voucher Baru</h3>
    <form method="POST" action="{{ route('hotspot.generate') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
      @csrf
      <select name="package_id" required class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs lg:col-span-2 dark:border-slate-700 dark:bg-slate-800">
        @forelse($packages as $pkg)
          <option value="{{ $pkg->id }}">{{ $pkg->name }} ({{ $pkg->rate_limit }}) — Rp {{ number_format($pkg->totalWithPpn(), 0, ',', '.') }}</option>
        @empty
          <option value="">-- Buat Paket Hotspot terlebih dahulu --</option>
        @endforelse
      </select>
      <select name="pop_id" required class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
        @foreach($pops as $pop)<option value="{{ $pop->id }}">{{ $pop->name }}</option>@endforeach
      </select>
      <input type="number" name="quantity" value="10" min="1" max="100" required class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="prefix" value="YL" maxlength="6" required class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <div class="flex gap-2">
        <input type="text" name="reseller_name" placeholder="Reseller / Kios" class="h-9 min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
        <button type="submit" class="h-9 shrink-0 rounded-xl bg-amber-400 px-4 text-xs font-semibold text-slate-950 hover:bg-amber-500">Generate</button>
      </div>
    </form>
  </div>

  <div class="overflow-hidden rounded-2xl border border-slate-200/85 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-semibold uppercase text-slate-500 dark:border-slate-800 dark:bg-slate-800/50">
          <tr><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Batch</th><th class="px-4 py-3">Paket</th><th class="px-4 py-3">POP / Reseller</th><th class="px-4 py-3">Harga</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          @forelse($vouchers as $v)
            <tr>
              <td class="px-4 py-3 font-mono font-semibold">{{ $v->code }} <span class="font-normal text-slate-400">/ {{ $v->password }}</span></td>
              <td class="px-4 py-3">{{ $v->batch_code }}</td>
              <td class="px-4 py-3">{{ $v->package?->name }} ({{ $v->package?->rate_limit }})</td>
              <td class="px-4 py-3">{{ $v->pop?->name }} · {{ $v->reseller_name }}</td>
              <td class="px-4 py-3 font-medium">Rp {{ number_format($v->price, 0, ',', '.') }}</td>
              <td class="px-4 py-3"><span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">{{ ucfirst($v->status) }}</span></td>
              <td class="px-4 py-3 text-right">
                <form method="POST" action="{{ route('hotspot.toggle', $v) }}">@csrf
                  <button type="submit" class="rounded-lg border border-slate-200 px-2.5 py-1 text-[11px] font-semibold">{{ $v->status === 'disabled' ? 'Aktifkan' : 'Nonaktifkan' }}</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Belum ada voucher.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
