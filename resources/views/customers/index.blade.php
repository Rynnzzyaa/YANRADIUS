@extends('layouts.app')

@section('content')
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h2 class="text-xl font-bold text-slate-900 dark:text-white">Manajemen Pelanggan &amp; Perangkat</h2>
      <p class="text-xs text-slate-500 dark:text-slate-400">Kelola profil PPPoE, status koneksi dari <code>radacct</code>, isolir otomatis, dan detail teknis ONT/OLT/ODP.</p>
    </div>
    <form method="GET" action="{{ route('customers.index') }}" class="flex flex-wrap items-center gap-2">
      <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / username / SN ONT..." class="h-9 rounded-xl border border-slate-200 bg-white px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <select name="status" onchange="this.form.submit()" class="h-9 rounded-xl border border-slate-200 bg-white px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
        <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
        <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
        <option value="terisolir" {{ $status === 'terisolir' ? 'selected' : '' }}>Terisolir</option>
        <option value="suspend" {{ $status === 'suspend' ? 'selected' : '' }}>Suspend / Cuti</option>
        <option value="berhenti" {{ $status === 'berhenti' ? 'selected' : '' }}>Berhenti</option>
      </select>
      <button type="submit" class="h-9 rounded-xl bg-slate-900 px-3.5 text-xs font-semibold text-white dark:bg-slate-700">Cari</button>
    </form>
  </div>

  <!-- Tabel Pelanggan -->
  <div class="overflow-hidden rounded-2xl border border-slate-200/85 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-semibold uppercase text-slate-500 dark:border-slate-800 dark:bg-slate-800/50">
          <tr>
            <th class="px-4 py-3">Pelanggan</th>
            <th class="px-4 py-3">PPPoE</th>
            <th class="px-4 py-3">POP / OLT / ODP</th>
            <th class="px-4 py-3">Paket &amp; Skema</th>
            <th class="px-4 py-3">Sesi Online</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          @forelse($customers as $c)
            @php $onlineIp = $onlineSessions[$c->username] ?? null; @endphp
            <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
              <td class="px-4 py-3">
                <a href="{{ route('customers.show', $c) }}" class="font-semibold text-slate-900 hover:text-amber-700 dark:text-white">{{ $c->name }}</a>
                <p class="text-[11px] text-slate-400">{{ $c->customer_code }} · {{ $c->phone }}</p>
              </td>
              <td class="px-4 py-3 font-mono text-[11px]">
                <p class="font-semibold">{{ $c->username }}</p>
                <p class="text-slate-400">{{ $c->static_ip ?? 'Dynamic IP' }}</p>
              </td>
              <td class="px-4 py-3">
                <p class="font-medium">{{ $c->pop?->name }}</p>
                <p class="text-[11px] text-slate-400">{{ $c->olt?->name ?? '-' }} / {{ $c->odp?->name ?? '-' }}</p>
              </td>
              <td class="px-4 py-3">
                <p class="font-medium">{{ $c->package?->name }}</p>
                <p class="text-[11px] text-slate-400">{{ $c->billing_scheme === 'prabayar_fixed' ? 'Fixed Tgl ' . $c->billing_day : 'Cycle 30 Hr' }}</p>
              </td>
              <td class="px-4 py-3">
                @if($onlineIp)
                  <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>{{ $onlineIp }}
                  </span>
                @else
                  <span class="text-[11px] text-slate-400">Offline</span>
                @endif
              </td>
              <td class="px-4 py-3">
                <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $c->status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : ($c->status === 'terisolir' ? 'bg-orange-50 text-orange-700' : 'bg-slate-100 text-slate-600') }}">
                  {{ ucfirst($c->status) }}
                </span>
              </td>
              <td class="px-4 py-3 text-right">
                <div class="inline-flex items-center gap-1.5">
                  <a href="{{ route('customers.show', $c) }}" class="rounded-lg border border-slate-200 px-2.5 py-1 text-[11px] font-semibold text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200">Detail</a>
                  <form method="POST" action="{{ route('customers.toggle-isolir', $c) }}">
                    @csrf
                    <button type="submit" class="rounded-lg border px-2.5 py-1 text-[11px] font-semibold {{ $c->status === 'terisolir' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-orange-200 bg-orange-50 text-orange-700' }}">
                      {{ $c->status === 'terisolir' ? 'Buka Isolir' : 'Isolir' }}
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Belum ada pelanggan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
