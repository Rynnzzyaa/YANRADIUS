@extends('layouts.app')

@section('content')
  <div>
    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Konsol NOC &amp; Monitoring Sesi RADIUS</h2>
    <p class="text-xs text-slate-500 dark:text-slate-400">Kelola insiden aktif, pantau sesi online <code>radacct</code>, putus sesi via CoA (port 3799), dan lihat log autentikasi <code>radpostauth</code>.</p>
  </div>

  <!-- Catat Insiden Baru -->
  <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <h3 class="mb-3 text-sm font-semibold text-slate-900 dark:text-white">Laporkan Insiden NOC</h3>
    <form method="POST" action="{{ route('noc.incidents.store') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
      @csrf
      <select name="pop_id" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
        @foreach($pops as $pop)
          <option value="{{ $pop->id }}">{{ $pop->name }}</option>
        @endforeach
      </select>
      <input type="text" name="affected_node" required placeholder="Node Terdampak (OLT-01)" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="title" required placeholder="Ringkasan Insiden *" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs lg:col-span-2 dark:border-slate-700 dark:bg-slate-800" />
      <div class="flex min-w-0 gap-2 lg:col-span-2">
        <input type="number" name="impacted_customers" value="10" min="0" title="Jumlah pelanggan terdampak" class="h-9 w-20 shrink-0 rounded-xl border border-slate-200 bg-slate-50/70 px-2.5 text-xs dark:border-slate-700 dark:bg-slate-800" />
        <select name="severity" class="h-9 min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50/70 px-2 text-xs dark:border-slate-700 dark:bg-slate-800">
          <option value="critical">Critical</option>
          <option value="warning">Warning</option>
        </select>
        <button type="submit" class="h-9 shrink-0 rounded-xl bg-red-600 px-3.5 text-xs font-semibold text-white hover:bg-red-700">Publikasikan</button>
      </div>
    </form>
  </div>

  <!-- Daftar Insiden -->
  <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <h3 class="mb-3 text-sm font-semibold text-slate-900 dark:text-white">Daftar Insiden Jaringan</h3>
    <div class="space-y-2.5">
      @foreach($incidents as $inc)
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border px-4 py-3 text-xs {{ $inc->status === 'active' ? 'border-red-200 bg-red-50/70 dark:border-red-900/50 dark:bg-red-950/30' : 'border-slate-100 bg-slate-50/50 dark:border-slate-800 dark:bg-slate-800/30' }}">
          <div>
            <p class="font-semibold text-slate-900 dark:text-white">[{{ $inc->affected_node }}] {{ $inc->title }}</p>
            <p class="mt-0.5 text-[11px] text-slate-500">{{ $inc->pop?->name }} · {{ $inc->impacted_customers }} pelanggan terdampak · Mulai {{ $inc->started_at?->diffForHumans() }}</p>
          </div>
          @if($inc->status === 'active')
            <form method="POST" action="{{ route('noc.incidents.resolve', $inc) }}">
              @csrf
              <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-emerald-700">Tandai Selesai</button>
            </form>
          @else
            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">Resolved</span>
          @endif
        </div>
      @endforeach
    </div>
  </div>

  <!-- Sesi Online radacct & Log radpostauth -->
  <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="overflow-hidden rounded-2xl border border-slate-200/85 bg-white shadow-sm lg:col-span-2 dark:border-slate-800 dark:bg-slate-900">
      <div class="border-b border-slate-100 px-5 py-3.5 dark:border-slate-800">
        <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Sesi Online Aktif (<code>radacct</code>)</h3>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="bg-slate-50/70 text-[11px] uppercase text-slate-500 dark:bg-slate-800/50">
            <tr>
              <th class="px-4 py-2.5">Username</th>
              <th class="px-4 py-2.5">Tipe</th>
              <th class="px-4 py-2.5">IP Pelanggan / NAS</th>
              <th class="px-4 py-2.5">Trafik (In/Out)</th>
              <th class="px-4 py-2.5 text-right">CoA</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($activeSessions as $s)
              <tr>
                <td class="px-4 py-2.5 font-mono font-semibold text-slate-900 dark:text-white">{{ $s->username }}</td>
                <td class="px-4 py-2.5">{{ $s->nasporttype }}</td>
                <td class="px-4 py-2.5 font-mono text-[11px]">{{ $s->framedipaddress }} <span class="text-slate-400">({{ $s->nasipaddress }})</span></td>
                <td class="px-4 py-2.5 text-[11px]">{{ number_format(($s->acctinputoctets ?? 0) / 1048576, 1) }} MB / {{ number_format(($s->acctoutputoctets ?? 0) / 1048576, 1) }} MB</td>
                <td class="px-4 py-2.5 text-right">
                  <form method="POST" action="{{ route('noc.disconnect') }}">
                    @csrf
                    <input type="hidden" name="username" value="{{ $s->username }}" />
                    <input type="hidden" name="nas_ip" value="{{ $s->nasipaddress }}" />
                    <input type="hidden" name="session_id" value="{{ $s->acctsessionid }}" />
                    <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-[11px] font-semibold text-red-600 hover:bg-red-50">Disconnect</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Tidak ada sesi aktif.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/85 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
      <div class="border-b border-slate-100 px-5 py-3.5 dark:border-slate-800">
        <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Log Auth (<code>radpostauth</code>)</h3>
      </div>
      <div class="divide-y divide-slate-100 p-4 text-xs dark:divide-slate-800">
        @foreach($authLogs as $log)
          <div class="flex items-center justify-between py-2 first:pt-0 last:pb-0">
            <div>
              <p class="font-mono font-semibold text-slate-800 dark:text-slate-100">{{ $log->username }}</p>
              <p class="text-[11px] text-slate-400">{{ $log->authdate?->diffForHumans() }}</p>
            </div>
            <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $log->reply === 'Access-Accept' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-300' }}">
              {{ $log->reply }}
            </span>
          </div>
        @endforeach
      </div>
    </div>
  </div>
@endsection
