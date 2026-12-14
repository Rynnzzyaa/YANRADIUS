@extends('layouts.app')

@section('content')
  <div>
    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Manajemen Router NAS, POP, OLT &amp; Master ODP</h2>
    <p class="text-xs text-slate-500 dark:text-slate-400">Router otomatis tersinkronisasi ke tabel <code>nas</code> FreeRADIUS. OLT &amp; ODP digunakan untuk pemetaan kapasitas saat aktivasi PSB.</p>
  </div>

  <!-- Tambah POP / Area -->
  <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <h3 class="mb-3 text-sm font-semibold text-slate-900 dark:text-white">Area / POP Lokasi ({{ $pops->count() }} terdaftar)</h3>
    <form method="POST" action="{{ route('infrastructure.pops.store') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-4">
      @csrf
      <input type="text" name="code" required placeholder="Kode POP (mis. JKT-SEL)" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs uppercase dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="name" required placeholder="Nama POP (POP Jakarta Selatan)" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="city" required placeholder="Kota / Wilayah" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <button type="submit" class="h-9 rounded-xl bg-slate-900 px-4 text-xs font-semibold text-white hover:bg-slate-800 dark:bg-amber-400 dark:text-slate-950">+ Tambah POP</button>
    </form>
  </div>

  <!-- CRUD Router MikroTik -->
  <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <h3 class="mb-3 text-sm font-semibold text-slate-900 dark:text-white">Tambah Router MikroTik (NAS FreeRADIUS)</h3>
    <form method="POST" action="{{ route('infrastructure.routers.store') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-7">
      @csrf
      <select name="pop_id" required class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
        @foreach($pops as $pop)<option value="{{ $pop->id }}">{{ $pop->name }}</option>@endforeach
      </select>
      <input type="text" name="name" required placeholder="Nama (BRAS-JKT-02)" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="nas_ip" required placeholder="NAS IP (10.10.5.1)" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 font-mono text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="radius_secret" required value="{{ config('radius.default_secret') }}" placeholder="RADIUS Secret" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="number" name="api_port" value="8728" required title="API Port" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="hidden" name="ssh_port" value="22" />
      <input type="number" name="coa_port" value="3799" required title="CoA Port" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <button type="submit" class="h-9 rounded-xl bg-amber-400 px-4 text-xs font-semibold text-slate-950 hover:bg-amber-500">+ Tambah Router</button>
    </form>

    <div class="mt-4 overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-slate-100 text-[11px] uppercase text-slate-400 dark:border-slate-800">
          <tr><th class="py-2">Router</th><th class="py-2">IP NAS</th><th class="py-2">POP</th><th class="py-2">Port (API/CoA)</th><th class="py-2">Hasil Tes Terakhir</th><th class="py-2 text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          @foreach($routers as $r)
            <tr>
              <td class="py-2.5 font-semibold">{{ $r->name }}</td>
              <td class="py-2.5 font-mono">{{ $r->nas_ip }}</td>
              <td class="py-2.5">{{ $r->pop?->name }}</td>
              <td class="py-2.5 font-mono">{{ $r->api_port }} / {{ $r->coa_port }}</td>
              <td class="py-2.5 text-[11px] text-slate-500">{{ $r->last_test_status ?? '-' }}</td>
              <td class="py-2.5 text-right">
                <div class="inline-flex gap-1.5">
                  <form method="POST" action="{{ route('infrastructure.routers.test', $r) }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-amber-300 bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-900">Test Koneksi</button>
                  </form>
                  <form method="POST" action="{{ route('infrastructure.routers.destroy', $r) }}" onsubmit="return confirm('Hapus router ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-lg border border-red-200 px-2 py-1 text-[11px] font-semibold text-red-600">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- Master Data OLT & ODP -->
  <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    <!-- OLT -->
    <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
      <h3 class="mb-3 text-sm font-semibold text-slate-900 dark:text-white">Master Perangkat OLT</h3>
      <form method="POST" action="{{ route('infrastructure.olts.store') }}" class="mb-4 grid grid-cols-2 gap-2">
        @csrf
        <select name="pop_id" class="h-8 rounded-xl border border-slate-200 bg-slate-50 px-2.5 text-xs dark:border-slate-700 dark:bg-slate-800">
          @foreach($pops as $pop)<option value="{{ $pop->id }}">{{ $pop->name }}</option>@endforeach
        </select>
        <input type="text" name="name" required placeholder="Nama OLT (OLT-JKT-02)" class="h-8 rounded-xl border border-slate-200 bg-slate-50 px-2.5 text-xs dark:border-slate-700 dark:bg-slate-800" />
        <input type="text" name="vendor" value="ZTE C320" required class="h-8 rounded-xl border border-slate-200 bg-slate-50 px-2.5 text-xs dark:border-slate-700 dark:bg-slate-800" />
        <input type="text" name="ip_address" required placeholder="IP OLT (172.20.1.12)" class="h-8 rounded-xl border border-slate-200 bg-slate-50 px-2.5 font-mono text-xs dark:border-slate-700 dark:bg-slate-800" />
        <input type="number" name="pon_ports" value="16" class="h-8 rounded-xl border border-slate-200 bg-slate-50 px-2.5 text-xs dark:border-slate-700 dark:bg-slate-800" />
        <button type="submit" class="h-8 rounded-xl bg-amber-400 text-xs font-semibold text-slate-950">+ Tambah OLT</button>
      </form>
      <div class="space-y-2 text-xs">
        @foreach($olts as $olt)
          <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/60 px-3 py-2 dark:border-slate-800 dark:bg-slate-800/40">
            <div>
              <p class="font-semibold">{{ $olt->name }} <span class="text-slate-400">({{ $olt->vendor }})</span></p>
              <p class="text-[11px] text-slate-400">{{ $olt->pop?->name }} · IP {{ $olt->ip_address }} · {{ $olt->pon_ports }} PON Ports</p>
            </div>
            <span class="font-semibold text-emerald-600">{{ ucfirst($olt->status) }}</span>
          </div>
        @endforeach
      </div>
    </div>

    <!-- ODP -->
    <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
      <h3 class="mb-3 text-sm font-semibold text-slate-900 dark:text-white">Master ODP &amp; Kapasitas Port</h3>
      <form method="POST" action="{{ route('infrastructure.odps.store') }}" class="mb-4 grid grid-cols-2 gap-2">
        @csrf
        <select name="pop_id" class="h-8 rounded-xl border border-slate-200 bg-slate-50 px-2.5 text-xs dark:border-slate-700 dark:bg-slate-800">
          @foreach($pops as $pop)<option value="{{ $pop->id }}">{{ $pop->name }}</option>@endforeach
        </select>
        <select name="olt_device_id" class="h-8 rounded-xl border border-slate-200 bg-slate-50 px-2.5 text-xs dark:border-slate-700 dark:bg-slate-800">
          @foreach($olts as $olt)<option value="{{ $olt->id }}">{{ $olt->name }}</option>@endforeach
        </select>
        <input type="text" name="name" required placeholder="Nama ODP (ODP-KMG-09)" class="h-8 rounded-xl border border-slate-200 bg-slate-50 px-2.5 text-xs dark:border-slate-700 dark:bg-slate-800" />
        <input type="text" name="coordinates" placeholder="Koordinat (-6.26, 106.81)" class="h-8 rounded-xl border border-slate-200 bg-slate-50 px-2.5 text-xs dark:border-slate-700 dark:bg-slate-800" />
        <div class="flex gap-2">
          <input type="number" name="capacity_ports" value="8" min="2" title="Kapasitas Port" class="h-8 w-1/2 rounded-xl border border-slate-200 bg-slate-50 px-2.5 text-xs dark:border-slate-700 dark:bg-slate-800" />
          <input type="number" name="used_ports" value="0" min="0" title="Terpakai" class="h-8 w-1/2 rounded-xl border border-slate-200 bg-slate-50 px-2.5 text-xs dark:border-slate-700 dark:bg-slate-800" />
        </div>
        <button type="submit" class="h-8 rounded-xl bg-amber-400 text-xs font-semibold text-slate-950">+ Tambah ODP</button>
      </form>
      <div class="max-h-64 space-y-2 overflow-y-auto text-xs">
        @foreach($odps as $odp)
          <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/60 px-3 py-2 dark:border-slate-800 dark:bg-slate-800/40">
            <div>
              <p class="font-semibold">{{ $odp->name }} <span class="text-slate-400">({{ $odp->olt?->name }})</span></p>
              <p class="text-[11px] text-slate-400">{{ $odp->area_notes ?? $odp->pop?->name }} · {{ $odp->coordinates }}</p>
            </div>
            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $odp->availablePorts() <= 1 ? 'bg-orange-100 text-orange-800' : 'bg-emerald-50 text-emerald-700' }}">
              {{ $odp->used_ports }}/{{ $odp->capacity_ports }} port
            </span>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- Script MikroTik -->
  <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Script MikroTik RouterOS (RADIUS + CoA Incoming + Firewall Isolir)</h3>
    <pre class="mt-3 overflow-x-auto rounded-xl bg-slate-900 p-4 font-mono text-[11px] leading-relaxed text-amber-200">/radius add service=ppp,hotspot address=&lt;IP_SERVER_RADIUS&gt; secret="{{ config('radius.default_secret') }}" authentication-port=1812 accounting-port=1813 timeout=3000ms
/radius incoming set accept=yes port=3799
/ppp aaa set use-radius=yes accounting=yes interim-update=5m
/ip hotspot profile set [find default=yes] use-radius=yes radius-accounting=yes radius-interim-update=5m
/ip firewall filter add chain=forward src-address-list=ISOLIR protocol=tcp dst-port=80,443 action=drop comment="Blokir trafik pelanggan ISOLIR"</pre>
  </div>
@endsection
