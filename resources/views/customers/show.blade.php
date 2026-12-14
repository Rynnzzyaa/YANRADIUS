@extends('layouts.app')

@section('content')
  <div class="flex flex-wrap items-center justify-between gap-3">
    <div>
      <a href="{{ route('customers.index') }}" class="text-xs font-semibold text-amber-700 hover:underline dark:text-amber-400">&larr; Kembali ke Daftar Pelanggan</a>
      <h2 class="mt-1 text-xl font-bold text-slate-900 dark:text-white">{{ $customer->name }} <span class="font-mono text-sm font-normal text-slate-400">({{ $customer->customer_code }})</span></h2>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ $waUrl }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
        Chat WhatsApp Pelanggan
      </a>
      <form method="POST" action="{{ route('customers.toggle-isolir', $customer) }}">
        @csrf
        <button type="submit" class="rounded-xl border px-3.5 py-2 text-xs font-semibold {{ $customer->status === 'terisolir' ? 'border-emerald-300 bg-emerald-50 text-emerald-700' : 'border-orange-300 bg-orange-50 text-orange-700' }}">
          {{ $customer->status === 'terisolir' ? 'Aktifkan Kembali (Buka Isolir)' : 'Isolir Pelanggan' }}
        </button>
      </form>
      @if($activeSession)
        <form method="POST" action="{{ route('customers.disconnect', $customer) }}">
          @csrf
          <button type="submit" class="rounded-xl bg-red-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-red-700">Kick / Disconnect PPPoE</button>
        </form>
      @endif
    </div>
  </div>

  <!-- Info Profil + Teknis -->
  <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
      <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Profil &amp; Alamat</h3>
      <dl class="mt-3 space-y-2 text-xs">
        <div class="flex justify-between"><dt class="text-slate-400">NIK</dt><dd class="font-mono">{{ $customer->nik ?? '-' }}</dd></div>
        <div class="flex justify-between"><dt class="text-slate-400">WhatsApp</dt><dd class="font-semibold">{{ $customer->phone }}</dd></div>
        <div class="flex justify-between"><dt class="text-slate-400">POP / Area</dt><dd>{{ $customer->pop?->name }}</dd></div>
        <div class="flex justify-between"><dt class="text-slate-400">Skema Billing</dt><dd>{{ $customer->billing_scheme === 'prabayar_fixed' ? 'Prabayar Fixed (Tgl ' . $customer->billing_day . ')' : 'Prabayar Cycle (30 Hr)' }}</dd></div>
        <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
          <dt class="text-slate-400">Alamat Pemasangan</dt>
          <dd class="mt-1 text-slate-700 dark:text-slate-200">{{ $customer->address }} {{ $customer->rt_rw ? 'RT/RW ' . $customer->rt_rw : '' }} {{ $customer->village_district }}</dd>
          @if($customer->coordinates)
            <dd class="mt-1 font-mono text-[11px] text-amber-700 dark:text-amber-400">{{ $customer->coordinates }}</dd>
          @endif
        </div>
      </dl>
    </div>

    <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm lg:col-span-2 dark:border-slate-800 dark:bg-slate-900">
      <div class="flex items-center justify-between">
        <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Info Teknis, Perangkat FTTH &amp; Konfigurasi FreeRADIUS</h3>
        @if($activeSession)
          <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Online · {{ $activeSession->framedipaddress }} (Uptime {{ gmdate('H:i:s', (int)$activeSession->acctsessiontime) }})</span>
        @else
          <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">Offline</span>
        @endif
      </div>

      <form method="POST" action="{{ route('customers.update', $customer) }}" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
        @csrf
        @method('PUT')
        <div>
          <label class="text-[11px] text-slate-400">Username PPPoE</label>
          <input type="text" value="{{ $customer->username }}" disabled class="mt-1 h-9 w-full rounded-xl border border-slate-200 bg-slate-100 px-3 font-mono text-xs dark:border-slate-700 dark:bg-slate-800" />
        </div>
        <div>
          <label class="text-[11px] text-slate-400">Password PPPoE</label>
          <input type="text" name="password" value="{{ $customer->password }}" required class="mt-1 h-9 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 font-mono text-xs dark:border-slate-700 dark:bg-slate-800" />
        </div>
        <div>
          <label class="text-[11px] text-slate-400">Paket Layanan (Auto Sync + CoA)</label>
          <select name="package_id" class="mt-1 h-9 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
            @foreach($packages as $pkg)
              <option value="{{ $pkg->id }}" {{ $customer->package_id === $pkg->id ? 'selected' : '' }}>{{ $pkg->name }} ({{ $pkg->rate_limit }})</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="text-[11px] text-slate-400">IP Statis (Opsional -> radreply)</label>
          <input type="text" name="static_ip" value="{{ $customer->static_ip }}" placeholder="Dinamis dari Pool" class="mt-1 h-9 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 font-mono text-xs dark:border-slate-700 dark:bg-slate-800" />
        </div>
        <div>
          <label class="text-[11px] text-slate-400">SN ONT / PON / VLAN</label>
          <div class="mt-1 flex gap-1.5">
            <input type="text" name="ont_sn" value="{{ $customer->ont_sn }}" placeholder="SN ONT" class="h-9 w-1/2 rounded-xl border border-slate-200 bg-slate-50 px-2.5 font-mono text-xs dark:border-slate-700 dark:bg-slate-800" />
            <input type="text" name="pon_port" value="{{ $customer->pon_port }}" placeholder="PON" class="h-9 w-1/4 rounded-xl border border-slate-200 bg-slate-50 px-2 text-xs dark:border-slate-700 dark:bg-slate-800" />
            <input type="text" name="vlan_id" value="{{ $customer->vlan_id }}" placeholder="VLAN" class="h-9 w-1/4 rounded-xl border border-slate-200 bg-slate-50 px-2 text-xs dark:border-slate-700 dark:bg-slate-800" />
          </div>
        </div>
        <div>
          <label class="text-[11px] text-slate-400">Status Layanan</label>
          <div class="mt-1 flex gap-2">
            <select name="status" class="h-9 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-2.5 text-xs dark:border-slate-700 dark:bg-slate-800">
              @foreach(['aktif', 'terisolir', 'suspend', 'berhenti'] as $st)
                <option value="{{ $st }}" {{ $customer->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
              @endforeach
            </select>
            <button type="submit" class="h-9 rounded-xl bg-amber-400 px-3.5 text-xs font-semibold text-slate-950 hover:bg-amber-500">Simpan &amp; Sync</button>
          </div>
        </div>
      </form>
      <p class="mt-3 text-[11px] text-slate-400">OLT: <strong>{{ $customer->olt?->name ?? '-' }}</strong> · ODP: <strong>{{ $customer->odp?->name ?? '-' }}</strong> · Redaman: <strong>{{ $customer->signal_dbm ?? '-' }}</strong> · Pemakaian Bulan Ini: <strong>{{ number_format(($monthlyUsage->total_down ?? 0) / 1073741824, 2) }} GB Down / {{ number_format(($monthlyUsage->total_up ?? 0) / 1073741824, 2) }} GB Up</strong></p>
    </div>
  </div>

  <!-- Riwayat Traffic & Tagihan -->
  <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    <div class="overflow-hidden rounded-2xl border border-slate-200/85 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
      <div class="border-b border-slate-100 px-5 py-3.5 dark:border-slate-800">
        <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Riwayat Sesi &amp; Traffic (<code>radacct</code>)</h3>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="bg-slate-50/70 text-[11px] uppercase text-slate-500 dark:bg-slate-800/50">
            <tr><th class="px-4 py-2.5">Mulai</th><th class="px-4 py-2.5">IP</th><th class="px-4 py-2.5">Durasi</th><th class="px-4 py-2.5">Down / Up</th></tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($trafficHistory as $tr)
              <tr>
                <td class="px-4 py-2.5 text-[11px]">{{ $tr->acctstarttime?->format('d M H:i') }}</td>
                <td class="px-4 py-2.5 font-mono text-[11px]">{{ $tr->framedipaddress }}</td>
                <td class="px-4 py-2.5 text-[11px]">{{ gmdate('H:i:s', (int) $tr->acctsessiontime) }}</td>
                <td class="px-4 py-2.5 text-[11px]">{{ number_format(($tr->acctoutputoctets ?? 0) / 1048576, 1) }} MB / {{ number_format(($tr->acctinputoctets ?? 0) / 1048576, 1) }} MB</td>
              </tr>
            @empty
              <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">Belum ada riwayat sesi.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/85 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
      <div class="border-b border-slate-100 px-5 py-3.5 dark:border-slate-800">
        <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Riwayat Tagihan &amp; Pembayaran</h3>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="bg-slate-50/70 text-[11px] uppercase text-slate-500 dark:bg-slate-800/50">
            <tr><th class="px-4 py-2.5">Invoice</th><th class="px-4 py-2.5">Periode</th><th class="px-4 py-2.5">Total</th><th class="px-4 py-2.5">Status</th><th class="px-4 py-2.5 text-right">Nota</th></tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($customer->invoices->sortByDesc('id') as $inv)
              <tr>
                <td class="px-4 py-2.5 font-mono font-semibold">{{ $inv->invoice_number }}</td>
                <td class="px-4 py-2.5">{{ $inv->period_label }} {{ $inv->is_prorated ? '(Prorata)' : '' }}</td>
                <td class="px-4 py-2.5 font-semibold">Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                <td class="px-4 py-2.5">
                  <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $inv->status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-orange-50 text-orange-700' }}">{{ strtoupper($inv->status) }}</span>
                </td>
                <td class="px-4 py-2.5 text-right">
                  <a href="{{ route('billing.print', $inv) }}" target="_blank" class="font-semibold text-amber-700 hover:underline">Cetak</a>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Belum ada tagihan.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
