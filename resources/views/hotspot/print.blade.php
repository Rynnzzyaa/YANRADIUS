<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Cetak Voucher Batch {{ $batch }} — NusaLink</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>@media print { .no-print { display: none !important; } body { background: #fff !important; } }</style>
</head>
<body class="bg-slate-100 p-6 text-slate-900">
  <div class="no-print mx-auto mb-6 flex max-w-5xl items-center justify-between rounded-xl border border-slate-200 bg-white px-5 py-3 shadow-sm">
    <div>
      <h1 class="text-sm font-bold">Cetak Kartu Voucher Hotspot — Batch {{ $batch }}</h1>
      <p class="text-xs text-slate-500">Total {{ $vouchers->count() }} voucher siap dicetak</p>
    </div>
    <button onclick="window.print()" class="rounded-lg bg-amber-400 px-4 py-2 text-xs font-bold text-slate-950 hover:bg-amber-500">Print Sekarang</button>
  </div>

  <div class="mx-auto grid max-w-5xl grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
    @foreach($vouchers as $v)
      <div class="rounded-xl border border-slate-300 bg-white p-3.5 shadow-sm break-inside-avoid">
        <div class="flex items-center justify-between border-b border-dashed border-slate-200 pb-2">
          <span class="text-xs font-bold">NusaLink WiFi</span>
          <span class="rounded bg-amber-100 px-1.5 py-0.5 text-[10px] font-bold text-amber-900">Rp {{ number_format($v->price, 0, ',', '.') }}</span>
        </div>
        <div class="my-2.5 text-center">
          <p class="text-[10px] uppercase tracking-wider text-slate-400">Kode Login / Password</p>
          <p class="mt-0.5 font-mono text-base font-bold tracking-wider">{{ $v->code }}</p>
          <p class="font-mono text-xs text-slate-500">Pass: {{ $v->password }}</p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-100 pt-2 text-[10px] text-slate-500">
          <span>{{ $v->package?->name }}</span>
          <span>{{ $v->package?->rate_limit }}</span>
        </div>
      </div>
    @endforeach
  </div>
</body>
</html>
