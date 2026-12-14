<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Invoice {{ $invoice->invoice_number }} — {{ $company['name'] }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @media print {
      .no-print { display: none !important; }
      body { background: #fff !important; }
    }
  </style>
</head>
<body class="bg-slate-100 p-6 text-slate-800">
  <div class="no-print mx-auto mb-5 flex max-w-2xl items-center justify-between rounded-xl border border-slate-200 bg-white px-5 py-3 shadow-sm">
    <span class="text-xs font-semibold text-slate-600">Pratinjau Nota / Invoice Pelanggan</span>
    <div class="flex gap-2">
      <a href="{{ $waUrl }}" target="_blank" class="rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-700">Kirim ke WhatsApp</a>
      <button onclick="window.print()" class="rounded-lg bg-amber-400 px-4 py-2 text-xs font-bold text-slate-950 hover:bg-amber-500">Cetak / Simpan PDF</button>
    </div>
  </div>

  <div class="mx-auto max-w-2xl rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
    <div class="flex items-start justify-between border-b border-slate-200 pb-6">
      <div>
        <h1 class="text-xl font-bold text-slate-900">{{ $company['name'] }}</h1>
        <p class="mt-1 text-xs text-slate-500">{{ $company['address'] }}</p>
        <p class="text-xs text-slate-500">Telp/WA: {{ $company['phone'] }}</p>
      </div>
      <div class="text-right">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Invoice Tagihan</p>
        <p class="mt-1 font-mono text-lg font-bold text-slate-900">{{ $invoice->invoice_number }}</p>
        <span class="mt-1 inline-block rounded-full px-3 py-0.5 text-xs font-bold {{ $invoice->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-orange-100 text-orange-800' }}">
          {{ $invoice->status === 'paid' ? 'LUNAS' : 'BELUM LUNAS' }}
        </span>
      </div>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-4 text-xs">
      <div>
        <p class="font-semibold uppercase text-slate-400">Ditagihkan Kepada</p>
        <p class="mt-1 text-sm font-bold text-slate-900">{{ $invoice->customer?->name }}</p>
        <p class="text-slate-600">ID/PPPoE: <span class="font-mono">{{ $invoice->customer?->username }}</span></p>
        <p class="text-slate-600">{{ $invoice->customer?->address }}</p>
      </div>
      <div class="text-right">
        <p class="font-semibold uppercase text-slate-400">Detail Periode</p>
        <p class="mt-1">Periode: <strong>{{ $invoice->period_label }}</strong></p>
        <p>Jatuh Tempo: <strong>{{ $invoice->due_date?->format('d M Y') }}</strong></p>
        @if($invoice->paid_at)
          <p class="text-emerald-700">Dibayar: {{ $invoice->paid_at->format('d M Y H:i') }} ({{ $invoice->payment_method }})</p>
        @endif
      </div>
    </div>

    <table class="mt-6 w-full border-t border-b border-slate-200 text-left text-xs">
      <thead>
        <tr class="border-b border-slate-200 text-slate-500">
          <th class="py-3">Deskripsi Layanan</th>
          <th class="py-3 text-right">Nominal</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="py-3">
            <p class="font-semibold text-slate-900">Langganan Internet — {{ $invoice->package?->name }} ({{ $invoice->package?->rate_limit }})</p>
            @if($invoice->is_prorated)<p class="text-[11px] text-amber-700">Perhitungan prorata bulan pertama</p>@endif
          </td>
          <td class="py-3 text-right font-semibold">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
        </tr>
        @if($invoice->ppn_amount > 0)
          <tr>
            <td class="py-2 text-slate-500">PPN</td>
            <td class="py-2 text-right">Rp {{ number_format($invoice->ppn_amount, 0, ',', '.') }}</td>
          </tr>
        @endif
      </tbody>
      <tfoot>
        <tr class="border-t border-slate-200 text-sm font-bold text-slate-900">
          <td class="py-3">Total Tagihan</td>
          <td class="py-3 text-right">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
        </tr>
      </tfoot>
    </table>

    <p class="mt-6 text-center text-[11px] text-slate-400">Terima kasih atas kepercayaan Anda menggunakan layanan NusaLink ISP. Pembayaran terkonfirmasi akan mengaktifkan layanan secara otomatis.</p>
  </div>
</body>
</html>
