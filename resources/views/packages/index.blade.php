@extends('layouts.app')

@section('content')
  <div>
    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Paket Layanan &amp; Profil RADIUS (<code>radgroupreply</code>)</h2>
    <p class="text-xs text-slate-500 dark:text-slate-400">Setiap paket &amp; profil isolir otomatis menulis atribut <code>Mikrotik-Rate-Limit</code>, <code>Framed-Pool</code>, dan redirect URL ke <code>radgroupreply</code>.</p>
  </div>

  <!-- Form Tambah Paket -->
  <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <h3 class="mb-3 text-sm font-semibold text-slate-900 dark:text-white">Tambah Paket Bandwidth Baru</h3>
    <form method="POST" action="{{ route('packages.store') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
      @csrf
      <input type="text" name="code" required placeholder="Kode (HOME-40M)" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="name" required placeholder="Nama Paket" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <select name="type" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
        <option value="pppoe">PPPoE Bulanan</option>
        <option value="hotspot">Hotspot Voucher</option>
      </select>
      <input type="number" name="price" required placeholder="Harga Dasar (Rp)" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <div class="flex items-center gap-2">
        <label class="flex items-center gap-1.5 text-xs"><input type="checkbox" name="include_ppn" value="1" class="rounded" /> +PPN</label>
        <input type="number" step="0.1" name="ppn_percent" value="11" class="h-9 w-20 rounded-xl border border-slate-200 bg-slate-50/70 px-2.5 text-xs dark:border-slate-700 dark:bg-slate-800" />
      </div>
      <input type="text" name="rate_limit" required placeholder="Rate Limit (40M/40M)" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="burst_limit" placeholder="Burst (50M/50M 25M/25M 10/10)" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="number" name="priority" value="8" min="1" max="8" placeholder="Priority (1-8)" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="ip_pool" value="pool-pppoe" placeholder="IP Pool" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="mikrotik_group" required placeholder="Group (PPPOE-40M / ISOLIR)" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="url" name="isolir_redirect_url" placeholder="URL Redirect Isolir (opsional)" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs sm:col-span-2 lg:col-span-3 dark:border-slate-700 dark:bg-slate-800" />
      <label class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-300">
        <input type="checkbox" name="is_isolir_profile" value="1" class="rounded" /> Jadikan Profil Isolir
      </label>
      <div class="flex justify-end">
        <input type="hidden" name="validity_days" value="30" />
        <button type="submit" class="h-9 w-full rounded-xl bg-amber-400 px-3.5 text-xs font-semibold text-slate-950 hover:bg-amber-500">+ Tambah &amp; Sync</button>
      </div>
    </form>
  </div>

  <!-- Daftar Paket & Profil Isolir -->
  <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
    @forelse($packages as $pkg)
      <div class="flex flex-col justify-between rounded-2xl border p-5 shadow-sm {{ $pkg->is_isolir_profile ? 'border-orange-300 bg-orange-50/40 dark:border-orange-500/40 dark:bg-orange-950/20' : 'border-slate-200/85 bg-white dark:border-slate-800 dark:bg-slate-900' }}">
        <div>
          <div class="flex items-center justify-between">
            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold uppercase {{ $pkg->is_isolir_profile ? 'bg-orange-100 text-orange-800' : ($pkg->type === 'pppoe' ? 'bg-amber-50 text-amber-800 dark:bg-amber-500/15 dark:text-amber-300' : 'bg-sky-50 text-sky-700') }}">
              {{ $pkg->is_isolir_profile ? 'Profil Isolir Khusus' : $pkg->type }}
            </span>
            <span class="font-mono text-[11px] text-slate-400">{{ $pkg->mikrotik_group }}</span>
          </div>
          <h4 class="mt-3 text-base font-bold text-slate-900 dark:text-white">{{ $pkg->name }}</h4>
          @if(!$pkg->is_isolir_profile)
            <p class="mt-1 text-xl font-bold text-amber-600 dark:text-amber-400">
              Rp {{ number_format($pkg->totalWithPpn(), 0, ',', '.') }}
              @if($pkg->include_ppn)<span class="text-[11px] font-normal text-slate-400">(incl. PPN {{ $pkg->ppn_percent }}%)</span>@endif
            </p>
          @endif

          <form method="POST" action="{{ route('packages.update', $pkg) }}" class="mt-3 space-y-2 text-xs">
            @csrf
            @method('PUT')
            <input type="hidden" name="name" value="{{ $pkg->name }}" />
            <input type="hidden" name="price" value="{{ $pkg->price }}" />
            <div class="grid grid-cols-2 gap-2">
              <div>
                <label class="text-[10px] text-slate-400">Rate Limit</label>
                <input type="text" name="rate_limit" value="{{ $pkg->rate_limit }}" class="h-8 w-full rounded-lg border border-slate-200 bg-white px-2 font-mono text-[11px] dark:border-slate-700 dark:bg-slate-800" />
              </div>
              <div>
                <label class="text-[10px] text-slate-400">IP Pool</label>
                <input type="text" name="ip_pool" value="{{ $pkg->ip_pool }}" class="h-8 w-full rounded-lg border border-slate-200 bg-white px-2 font-mono text-[11px] dark:border-slate-700 dark:bg-slate-800" />
              </div>
            </div>
            <div class="grid grid-cols-3 gap-2">
              <div class="col-span-2">
                <label class="text-[10px] text-slate-400">{{ $pkg->is_isolir_profile ? 'Redirect URL Isolir' : 'Burst Limit' }}</label>
                @if($pkg->is_isolir_profile)
                  <input type="url" name="isolir_redirect_url" value="{{ $pkg->isolir_redirect_url }}" class="h-8 w-full rounded-lg border border-slate-200 bg-white px-2 text-[11px] dark:border-slate-700 dark:bg-slate-800" />
                @else
                  <input type="text" name="burst_limit" value="{{ $pkg->burst_limit }}" class="h-8 w-full rounded-lg border border-slate-200 bg-white px-2 font-mono text-[11px] dark:border-slate-700 dark:bg-slate-800" />
                @endif
              </div>
              <div>
                <label class="text-[10px] text-slate-400">Priority</label>
                <input type="number" name="priority" value="{{ $pkg->priority }}" min="1" max="8" class="h-8 w-full rounded-lg border border-slate-200 bg-white px-2 text-[11px] dark:border-slate-700 dark:bg-slate-800" />
              </div>
            </div>
            <button type="submit" class="w-full rounded-lg border border-slate-200 bg-slate-50 py-1.5 text-[11px] font-semibold text-slate-700 hover:border-amber-300 hover:bg-amber-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
              Update &amp; Sync ke radgroupreply
            </button>
          </form>
        </div>

        <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-2.5 text-[11px] dark:border-slate-800">
          <span class="text-slate-400">{{ $pkg->customers_count }} pelanggan · {{ $pkg->vouchers_count }} voucher</span>
          @if(!$pkg->is_isolir_profile)
            <form method="POST" action="{{ route('packages.destroy', $pkg) }}" onsubmit="return confirm('Hapus paket ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="font-semibold text-red-600 hover:underline">Hapus</button>
            </form>
          @endif
        </div>
      </div>
    @empty
      <div class="md:col-span-2 lg:col-span-3 rounded-2xl border border-dashed border-slate-300 bg-white/70 p-8 text-center text-xs text-slate-500 dark:border-slate-700 dark:bg-slate-900/50 dark:text-slate-400">
        Belum ada paket layanan atau profil <code>radgroupreply</code> (database RADIUS masih kosong). Gunakan form di atas saat MikroTik siap dihubungkan.
      </div>
    @endforelse
  </div>
@endsection
