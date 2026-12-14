@extends('layouts.app')

@section('content')
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h2 class="text-xl font-bold text-slate-900 dark:text-white">Billing, Invoicing &amp; Auto-Isolir</h2>
      <p class="text-xs text-slate-500 dark:text-slate-400">Mendukung Prabayar Fixed (prorata awal) &amp; Cycle. Pelunasan otomatis memulihkan koneksi pelanggan via FreeRADIUS + CoA.</p>
    </div>
    <div class="flex flex-wrap gap-2">
      <form method="POST" action="{{ route('billing.generate') }}">
        @csrf
        <button type="submit" class="rounded-xl bg-amber-400 px-3.5 py-2 text-xs font-semibold text-slate-950 hover:bg-amber-500">Generate Tagihan Bulanan</button>
      </form>
      <form method="POST" action="{{ route('billing.auto-isolate') }}">
        @csrf
        <button type="submit" class="rounded-xl border border-orange-300 bg-orange-50 px-3.5 py-2 text-xs font-semibold text-orange-700 hover:bg-orange-100 dark:border-orange-500/30 dark:bg-orange-500/15 dark:text-orange-300">Jalankan Auto-Isolir Engine</button>
      </form>
    </div>
  </div>

  <!-- Summary Cards -->
  <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
    <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
      <p class="text-xs font-medium text-slate-500">Total Terbayar (Lunas)</p>
      <p class="mt-2 text-2xl font-bold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($summary['paid_total'], 0, ',', '.') }}</p>
    </div>
    <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
      <p class="text-xs font-medium text-slate-500">Belum Lunas (Unpaid)</p>
      <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">Rp {{ number_format($summary['unpaid_total'], 0, ',', '.') }}</p>
    </div>
    <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
      <p class="text-xs font-medium text-slate-500">Menunggak (Overdue)</p>
      <p class="mt-2 text-2xl font-bold text-orange-600 dark:text-orange-400">Rp {{ number_format($summary['overdue_total'], 0, ',', '.') }}</p>
      <p class="mt-1 text-[11px] text-slate-400">{{ $summary['overdue_count'] }} invoice lewat jatuh tempo</p>
    </div>
  </div>

  <!-- Filter -->
  <div class="flex gap-2">
    @foreach(['all' => 'Semua', 'unpaid' => 'Belum Bayar', 'overdue' => 'Menunggak', 'paid' => 'Lunas'] as $key => $label)
      <a href="{{ route('billing.index', ['status' => $key]) }}" class="rounded-xl border px-3 py-1.5 text-xs font-semibold {{ $status === $key ? 'border-amber-300 bg-amber-50 text-amber-900 dark:border-amber-500/40 dark:bg-amber-500/15 dark:text-amber-200' : 'border-slate-200 bg-white text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
        {{ $label }}
      </a>
    @endforeach
  </div>

  <!-- Tabel Invoice -->
  <div class="overflow-hidden rounded-2xl border border-slate-200/85 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-semibold uppercase text-slate-500 dark:border-slate-800 dark:bg-slate-800/50">
          <tr>
            <th class="px-4 py-3">Invoice</th>
            <th class="px-4 py-3">Pelanggan</th>
            <th class="px-4 py-3">Paket &amp; Periode</th>
            <th class="px-4 py-3">Total (+PPN)</th>
            <th class="px-4 py-3">Jatuh Tempo</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3 text-right">Aksi &amp; Pembayaran</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          @forelse($invoices as $inv)
            <tr>
              <td class="px-4 py-3 font-mono font-semibold text-slate-900 dark:text-white">
                {{ $inv->invoice_number }}
                @if($inv->is_prorated)<span class="block text-[10px] font-normal text-amber-600">Prorata</span>@endif
              </td>
              <td class="px-4 py-3">
                @if($inv->customer)
                  <a href="{{ route('customers.show', $inv->customer) }}" class="font-semibold hover:text-amber-700">{{ $inv->customer->name }}</a>
                @endif
                <p class="text-[11px] text-slate-400">{{ $inv->customer?->username }} · {{ $inv->customer?->pop?->name }}</p>
              </td>
              <td class="px-4 py-3">{{ $inv->package?->name }} ({{ $inv->period_label }})</td>
              <td class="px-4 py-3 font-semibold">
                Rp {{ number_format($inv->amount, 0, ',', '.') }}
                @if($inv->ppn_amount > 0)<span class="block text-[10px] font-normal text-slate-400">PPN Rp {{ number_format($inv->ppn_amount, 0, ',', '.') }}</span>@endif
              </td>
              <td class="px-4 py-3">{{ $inv->due_date?->format('d M Y') }}</td>
              <td class="px-4 py-3 whitespace-nowrap">
                @if($inv->status === 'paid')
                  <span class="inline-flex whitespace-nowrap rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">Lunas ({{ $inv->payment_method }})</span>
                @elseif($inv->status === 'overdue')
                  <span class="inline-flex whitespace-nowrap rounded-full bg-orange-50 px-2.5 py-1 text-[11px] font-semibold text-orange-700">Menunggak</span>
                @else
                  <span class="inline-flex whitespace-nowrap rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-800">Belum Bayar</span>
                @endif
              </td>
              <td class="px-4 py-3 text-right">
                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                  <a href="{{ route('billing.print', $inv) }}" target="_blank" class="rounded-lg border border-slate-200 px-2 py-1 text-[11px] font-semibold text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300">Nota PDF</a>
                  <a href="{{ $inv->wa_url }}" target="_blank" class="rounded-lg border border-emerald-200 bg-emerald-50 px-2 py-1 text-[11px] font-semibold text-emerald-700 hover:bg-emerald-100">WA</a>
                  @if($inv->status !== 'paid')
                    <form method="POST" action="{{ route('billing.pay', $inv) }}" enctype="multipart/form-data" class="inline-flex items-center gap-1">
                      @csrf
                      <select name="method" class="h-7 rounded-lg border border-slate-200 bg-slate-50 px-1.5 text-[11px] dark:border-slate-700 dark:bg-slate-800">
                        <option value="QRIS">QRIS</option>
                        <option value="Transfer Bank">Transfer</option>
                        <option value="Cash">Cash</option>
                      </select>
                      <input type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" title="Upload bukti bayar (opsional)" class="w-24 text-[10px]" />
                      <button type="submit" class="h-7 rounded-lg bg-emerald-600 px-2.5 text-[11px] font-semibold text-white hover:bg-emerald-700">Lunaskan</button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Tidak ada invoice.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
