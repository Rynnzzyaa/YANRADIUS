@extends('layouts.app')

@section('content')
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h2 class="text-xl font-bold text-slate-900 dark:text-white">Manajemen PSB (Pasang Baru) &amp; Onboarding</h2>
      <p class="text-xs text-slate-500 dark:text-slate-400">Alur: Prospek &rarr; Survei &rarr; Instalasi &rarr; Aktivasi NOC (One-Click Provisioning FreeRADIUS + Invoice Awal).</p>
    </div>
    <div class="flex flex-wrap gap-1.5">
      @foreach(['all' => 'Semua', 'prospek' => 'Prospek', 'survei' => 'Survei', 'instalasi' => 'Instalasi', 'aktivasi_noc' => 'Aktivasi NOC', 'aktif' => 'Aktif'] as $k => $lbl)
        <a href="{{ route('psb.index', ['status' => $k]) }}" class="rounded-xl border px-3 py-1.5 text-xs font-semibold {{ $status === $k ? 'border-amber-300 bg-amber-50 text-amber-900 dark:border-amber-500/30 dark:bg-amber-500/15 dark:text-amber-200' : 'border-slate-200 bg-white text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
          {{ $lbl }}
        </a>
      @endforeach
    </div>
  </div>

  <!-- Form Registrasi PSB Baru -->
  <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <h3 class="mb-3 text-sm font-semibold text-slate-900 dark:text-white">Registrasi Calon Pelanggan (PSB)</h3>
    <form method="POST" action="{{ route('psb.store') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
      @csrf
      <input type="text" name="full_name" required placeholder="Nama Lengkap *" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="nik" placeholder="NIK (16 digit)" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="whatsapp" required placeholder="No. WhatsApp (0812...) *" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <select name="pop_id" required class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
        @foreach($pops as $pop)<option value="{{ $pop->id }}">{{ $pop->name }}</option>@endforeach
      </select>
      <input type="text" name="address" required placeholder="Alamat Lengkap *" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs lg:col-span-2 dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="rt_rw" placeholder="RT/RW (003/005)" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="village_district" placeholder="Desa / Kecamatan" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="coordinates" placeholder="Koordinat Lat, Long" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <select name="package_id" required class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
        @forelse($packages as $pkg)
          <option value="{{ $pkg->id }}">{{ $pkg->name }} — Rp {{ number_format($pkg->totalWithPpn(), 0, ',', '.') }}</option>
        @empty
          <option value="">-- Buat Paket PPPoE terlebih dahulu --</option>
        @endforelse
      </select>
      <select name="billing_scheme" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
        <option value="prabayar_fixed">Prabayar Fixed (Prorata Awal)</option>
        <option value="prabayar_cycle">Prabayar Cycle (30 Hari Full)</option>
      </select>
      <div class="flex gap-2">
        <input type="number" name="billing_day" value="10" min="1" max="28" title="Tgl Jatuh Tempo (Fixed)" class="h-9 w-20 rounded-xl border border-slate-200 bg-slate-50/70 px-2.5 text-xs dark:border-slate-700 dark:bg-slate-800" />
        <button type="submit" class="h-9 flex-1 rounded-xl bg-amber-400 px-4 text-xs font-semibold text-slate-950 hover:bg-amber-500">+ Daftar PSB</button>
      </div>
    </form>
  </div>

  <!-- Antrean PSB & One-Click Provisioning NOC -->
  <div class="space-y-4">
    @foreach($registrations as $psb)
      <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
          <div>
            <div class="flex flex-wrap items-center gap-2">
              <span class="font-mono text-xs font-bold text-slate-900 dark:text-white">{{ $psb->registration_code }}</span>
              <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold uppercase text-amber-800 dark:bg-amber-500/15 dark:text-amber-300">
                {{ str_replace('_', ' ', $psb->status) }}
              </span>
              <span class="text-xs text-slate-400">{{ $psb->billing_scheme === 'prabayar_fixed' ? 'Prabayar Fixed (Prorata)' : 'Prabayar Cycle (30 Hari)' }}</span>
            </div>
            <h4 class="mt-1 text-base font-bold text-slate-900 dark:text-white">{{ $psb->full_name }} <span class="text-xs font-normal text-slate-400">({{ $psb->whatsapp }})</span></h4>
            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $psb->address }} {{ $psb->rt_rw ? 'RT/RW ' . $psb->rt_rw : '' }} {{ $psb->village_district }} · {{ $psb->pop?->name }} · Paket <strong>{{ $psb->package?->name }}</strong></p>
          </div>

          <div class="flex flex-wrap items-center gap-2">
            @if($psb->status !== 'aktif')
              <form method="POST" action="{{ route('psb.stage', $psb) }}" class="flex items-center gap-1.5">
                @csrf
                @method('PATCH')
                <select name="status" class="h-8 rounded-lg border border-slate-200 bg-slate-50 px-2 text-xs dark:border-slate-700 dark:bg-slate-800">
                  @foreach(['prospek', 'survei', 'instalasi', 'aktivasi_noc'] as $st)
                    <option value="{{ $st }}" {{ $psb->status === $st ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $st)) }}</option>
                  @endforeach
                </select>
                <button type="submit" class="h-8 rounded-lg border border-slate-200 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200">Update Tahap</button>
              </form>

              <button type="button" onclick="document.getElementById('noc-prov-{{ $psb->id }}').classList.toggle('hidden')" class="h-8 rounded-lg bg-emerald-600 px-3.5 text-xs font-semibold text-white hover:bg-emerald-700">
                One-Click Aktivasi NOC
              </button>
            @elseif($psb->customer)
              <a href="{{ route('customers.show', $psb->customer) }}" class="h-8 inline-flex items-center rounded-lg bg-slate-900 px-3 text-xs font-semibold text-white dark:bg-amber-400 dark:text-slate-950">Lihat Pelanggan Aktif &rarr;</a>
            @endif
          </div>
        </div>

        <!-- Form Aktivasi NOC (One-Click Provisioning) -->
        @if($psb->status !== 'aktif')
          <div id="noc-prov-{{ $psb->id }}" class="{{ $psb->status === 'aktivasi_noc' ? '' : 'hidden' }} mt-4 border-t border-slate-100 pt-4 dark:border-slate-800">
            <p class="mb-2.5 text-xs font-semibold text-emerald-700 dark:text-emerald-400">Form Aktivasi NOC — Otomatis membuat akun Pelanggan, FreeRADIUS (`radcheck`/`radusergroup`), Update Port ODP &amp; Invoice Pertama</p>
            <form method="POST" action="{{ route('psb.activate', $psb) }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
              @csrf
              <div class="flex gap-1.5">
                <input id="user-{{ $psb->id }}" type="text" name="username" required value="{{ Str::slug(explode(' ', $psb->full_name)[0]) . '.' . strtolower(substr($psb->registration_code, -4)) }}" placeholder="Username PPPoE *" class="h-9 min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3 font-mono text-xs dark:border-slate-700 dark:bg-slate-800" />
                <button type="button" onclick="genCreds({{ $psb->id }})" class="h-9 rounded-xl border border-amber-300 bg-amber-50 px-2.5 text-[11px] font-semibold text-amber-900">Auto</button>
              </div>
              <input id="pass-{{ $psb->id }}" type="text" name="password" required value="nusa{{ random_int(1000,9999) }}" placeholder="Password PPPoE *" class="h-9 rounded-xl border border-slate-200 bg-slate-50 px-3 font-mono text-xs dark:border-slate-700 dark:bg-slate-800" />
              <input type="text" name="ont_sn" required placeholder="SN ONT (mis. ZTEGC81A99) *" class="h-9 rounded-xl border border-slate-200 bg-slate-50 px-3 font-mono text-xs dark:border-slate-700 dark:bg-slate-800" />
              <input type="text" name="mac_address" placeholder="MAC Address ONT" class="h-9 rounded-xl border border-slate-200 bg-slate-50 px-3 font-mono text-xs dark:border-slate-700 dark:bg-slate-800" />
              <select name="olt_device_id" class="h-9 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
                <option value="">-- Pilih OLT --</option>
                @foreach($olts as $olt)<option value="{{ $olt->id }}">{{ $olt->name }} ({{ $olt->pop?->code }})</option>@endforeach
              </select>
              <select name="odp_device_id" class="h-9 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
                <option value="">-- Pilih ODP --</option>
                @foreach($odps as $odp)<option value="{{ $odp->id }}">{{ $odp->name }} (Sisa {{ $odp->availablePorts() }}/{{ $odp->capacity_ports }} port)</option>@endforeach
              </select>
              <div class="flex gap-2">
                <input type="text" name="pon_port" placeholder="PON (1/1/1)" class="h-9 w-1/2 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
                <input type="text" name="vlan_id" placeholder="VLAN (101)" class="h-9 w-1/2 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
              </div>
              <button type="submit" class="h-9 rounded-xl bg-emerald-600 px-4 text-xs font-bold text-white hover:bg-emerald-700">Aktivasi &amp; Terbitkan Invoice</button>
            </form>
          </div>
        @endif
      </div>
    @endforeach
    @if($registrations->isEmpty())
      <div class="rounded-2xl border border-dashed border-slate-300 bg-white/70 p-8 text-center text-xs text-slate-500 dark:border-slate-700 dark:bg-slate-900/50 dark:text-slate-400">
        Belum ada antrean PSB.
      </div>
    @endif
  </div>

  <script>
    function genCreds(id) {
      const rand = Math.random().toString(36).substring(2, 7);
      document.getElementById('user-' + id).value = 'pppoe_' + rand + '_' + id;
      document.getElementById('pass-' + id).value = 'nl' + Math.floor(100000 + Math.random() * 900000);
    }
  </script>
@endsection
