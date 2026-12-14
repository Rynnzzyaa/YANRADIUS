@extends('layouts.app')

@section('content')
  <!-- HEADER SAMBUTAN & QUICK ACTIONS -->
  <section class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
    <div>
      <div class="flex flex-wrap items-center gap-2.5">
        <h2 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-[26px] dark:text-white">Dasbor</h2>
        <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/15 dark:text-amber-300">
          <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
          FreeRADIUS Live Sync
        </span>
      </div>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
        Halo, <span class="font-medium text-slate-700 dark:text-slate-200">{{ $operator->name ?? 'Raka Pratama' }}</span> — Ringkasan operasional
        <span class="font-medium text-slate-700 dark:text-slate-200">{{ $selectedPop ? $selectedPop->name : 'Semua Lokasi (' . $kpis['total_pop'] . ' POP aktif)' }}</span>
        · {{ now()->locale('id')->translatedFormat('l, d F Y') }}
      </p>
    </div>

    <!-- Quick Action Buttons -->
    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('psb.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-amber-400 px-3.5 py-2 text-xs font-semibold text-slate-950 shadow-sm transition hover:bg-amber-500">
        + Tambah PSB
      </a>
      <a href="{{ route('billing.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:border-amber-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
        Input Pembayaran
      </a>
      <a href="{{ route('noc.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:border-amber-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
        Log Auth RADIUS
      </a>
    </div>
  </section>

  <!-- KARTU RINGKASAN KPI (GRID 6 KOLOM) -->
  <section class="overflow-hidden rounded-2xl border border-slate-200/85 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-3.5 dark:border-slate-800">
      <div class="flex items-center gap-2">
        <span class="h-2 w-2 rounded-full bg-amber-400"></span>
        <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">KPI Real-Time NOC &amp; Billing</h3>
      </div>
      <span class="text-[11px] font-medium text-slate-400">Terhubung langsung ke MySQL &amp; tabel FreeRADIUS</span>
    </div>

    <div class="grid grid-cols-2 gap-px bg-slate-100 sm:grid-cols-3 lg:grid-cols-6 dark:bg-slate-800">
      <a href="{{ route('customers.index') }}" class="bg-white p-4 transition hover:bg-slate-50/70 sm:p-5 dark:bg-slate-900 dark:hover:bg-slate-800/40">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Total Pelanggan</p>
        <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">{{ $kpis['total_pelanggan'] }}</p>
        <p class="mt-1 text-[11px] text-slate-400">{{ $kpis['pelanggan_aktif'] }} berstatus Aktif</p>
      </a>

      <a href="{{ route('customers.index', ['status' => 'aktif']) }}" class="bg-white p-4 transition hover:bg-slate-50/70 sm:p-5 dark:bg-slate-900 dark:hover:bg-slate-800/40">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Pelanggan Aktif</p>
        <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">{{ $kpis['pelanggan_aktif'] }}</p>
        <p class="mt-1 text-[11px] text-slate-400">{{ $kpis['pelanggan_suspend'] }} suspend/cuti</p>
      </a>

      <a href="{{ route('noc.index') }}" class="bg-white p-4 transition hover:bg-slate-50/70 sm:p-5 dark:bg-slate-900 dark:hover:bg-slate-800/40">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Sesi PPPoE Online</p>
        <p class="mt-2 text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $kpis['pppoe_online'] }}</p>
        <p class="mt-1 text-[11px] text-slate-400">{{ $kpis['total_online'] }} total sesi radacct</p>
      </a>

      <a href="{{ route('customers.index', ['status' => 'terisolir']) }}" class="bg-white p-4 transition hover:bg-slate-50/70 sm:p-5 dark:bg-slate-900 dark:hover:bg-slate-800/40">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Terisolir</p>
        <p class="mt-2 text-2xl font-bold text-orange-600 dark:text-orange-400">{{ $kpis['pelanggan_terisolir'] }}</p>
        <p class="mt-1 text-[11px] text-slate-400">Group ISOLIR FreeRADIUS</p>
      </a>

      <a href="{{ route('psb.index') }}" class="bg-white p-4 transition hover:bg-slate-50/70 sm:p-5 dark:bg-slate-900 dark:hover:bg-slate-800/40">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Antrean PSB Baru</p>
        <p class="mt-2 text-2xl font-bold text-orange-600 dark:text-orange-400">{{ $kpis['antrean_psb'] }}</p>
        <p class="mt-1 text-[11px] text-slate-400">Prospek s.d. Aktivasi NOC</p>
      </a>

      <a href="{{ route('hotspot.index') }}" class="bg-white p-4 transition hover:bg-slate-50/70 sm:p-5 dark:bg-slate-900 dark:hover:bg-slate-800/40">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Hotspot Online</p>
        <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">{{ $kpis['hotspot_online'] }}</p>
        <p class="mt-1 text-[11px] text-slate-400">{{ $kpis['hotspot_voucher_aktif'] }} voucher aktif</p>
      </a>

      <a href="{{ route('billing.index', ['status' => 'paid']) }}" class="bg-white p-4 transition hover:bg-slate-50/70 sm:p-5 dark:bg-slate-900 dark:hover:bg-slate-800/40">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Pendapatan Bulan Ini</p>
        <p class="mt-2 text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $kpis['pendapatan_bulan_ini'] }}</p>
        <p class="mt-1 text-[11px] text-slate-400">Invoice lunas bulan berjalan</p>
      </a>

      <a href="{{ route('billing.index', ['status' => 'overdue']) }}" class="bg-white p-4 transition hover:bg-slate-50/70 sm:p-5 dark:bg-slate-900 dark:hover:bg-slate-800/40">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Tagihan Belum Lunas</p>
        <p class="mt-2 text-2xl font-bold text-orange-600 dark:text-orange-400">{{ $kpis['tagihan_belum_lunas'] }}</p>
        <p class="mt-1 text-[11px] text-slate-400">{{ $kpis['overdue_count'] }} invoice lewat tempo</p>
      </a>

      <a href="{{ route('tickets.index') }}" class="bg-white p-4 transition hover:bg-slate-50/70 sm:p-5 dark:bg-slate-900 dark:hover:bg-slate-800/40">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Gangguan Terbuka</p>
        <p class="mt-2 text-2xl font-bold text-orange-600 dark:text-orange-400">{{ $kpis['gangguan_terbuka'] }}</p>
        <p class="mt-1 text-[11px] text-slate-400">Tiket aktif di helpdesk</p>
      </a>

      <a href="{{ route('infrastructure.index') }}" class="bg-white p-4 transition hover:bg-slate-50/70 sm:p-5 dark:bg-slate-900 dark:hover:bg-slate-800/40">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Infrastruktur</p>
        <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">{{ $kpis['infrastruktur'] }}</p>
        <p class="mt-1 text-[11px] text-slate-400">{{ $kpis['olt_odp_summary'] }}</p>
      </a>

      <a href="{{ route('infrastructure.index') }}" class="bg-white p-4 transition hover:bg-slate-50/70 sm:p-5 dark:bg-slate-900 dark:hover:bg-slate-800/40">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Total POP</p>
        <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">{{ $kpis['total_pop'] }}</p>
        <p class="mt-1 text-[11px] text-slate-400">Router NAS terhubung</p>
      </a>

      <div class="bg-white p-4 sm:p-5 dark:bg-slate-900">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Perizinan</p>
        <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">Lengkap</p>
        <p class="mt-1 text-[11px] text-slate-400">Jartaplok &amp; ISP aktif</p>
      </div>
    </div>
  </section>

  <!-- KEHADIRAN HARI INI -->
  <section class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div class="flex items-start gap-4">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-amber-200/80 bg-amber-50 text-amber-600 dark:border-amber-500/30 dark:bg-amber-500/15 dark:text-amber-400">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" /><polyline points="12 6 12 12 16 14" /></svg>
        </div>
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Kehadiran Hari Ini</h3>
            <span class="text-slate-300 dark:text-slate-600">•</span>
            <span class="text-xs text-slate-500">{{ $operator->roleLabel() ?? 'Operator' }}</span>
          </div>
          <p class="mt-1 text-base font-semibold text-slate-800 dark:text-slate-100">
            {{ $operator->shift_name ?? 'Helpdesk Pagi' }} <span class="font-normal text-slate-400">|</span>
            <span class="font-medium text-amber-700 dark:text-amber-300">{{ $operator->shift_hours ?? '07:00 – 15:00 WIB' }}</span>
          </p>
          <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
            {{ $operator->shift_location ?? 'Pos NOC Pusat' }} · Check-in pukul <strong class="text-slate-700 dark:text-slate-200">{{ $operator->checkin_time ?? '06:54 WIB' }}</strong>
          </p>
        </div>
      </div>
      <div class="text-left sm:text-right">
        <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Status Kehadiran</p>
        <div class="mt-1 inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1.5 text-xs font-semibold text-emerald-700 dark:border-emerald-500/30 dark:bg-emerald-500/15 dark:text-emerald-300">
          <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
          {{ $operator->attendance_status ?? 'Hadir · Tepat Waktu' }}
        </div>
      </div>
    </div>
  </section>

  <!-- GRAFIK & LIVE PPPoE SESSIONS -->
  <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <!-- Grafik Pertumbuhan & Pendapatan -->
    <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
      <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Pendapatan (Jt) &amp; Pelanggan</h3>
      <p class="text-xs text-slate-500">Tren 6 bulan terakhir</p>
      <div class="mt-4 h-56">
        <canvas id="growthChart"></canvas>
      </div>
    </div>

    <!-- Tabel Live PPPoE Sessions -->
    <div class="overflow-hidden rounded-2xl border border-slate-200/85 bg-white shadow-sm lg:col-span-2 dark:border-slate-800 dark:bg-slate-900">
      <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5 dark:border-slate-800">
        <div>
          <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Live PPPoE &amp; Hotspot Sessions (<code>radacct</code>)</h3>
          <p class="text-xs text-slate-500">Sesi aktif dengan <code>acctstoptime IS NULL</code></p>
        </div>
        <a href="{{ route('noc.index') }}" class="text-xs font-semibold text-amber-700 hover:underline dark:text-amber-400">Semua Sesi</a>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="bg-slate-50/70 text-[11px] uppercase text-slate-500 dark:bg-slate-800/50">
            <tr>
              <th class="px-4 py-2.5">Username</th>
              <th class="px-4 py-2.5">IP / MAC Address</th>
              <th class="px-4 py-2.5">NAS IP</th>
              <th class="px-4 py-2.5">Uptime</th>
              <th class="px-4 py-2.5">Down / Up</th>
              <th class="px-4 py-2.5 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($liveSessions as $s)
              <tr>
                <td class="px-4 py-2.5 font-mono font-semibold text-slate-900 dark:text-white">{{ $s->username }}</td>
                <td class="px-4 py-2.5 font-mono text-[11px]">
                  <p>{{ $s->framedipaddress }}</p>
                  <p class="text-slate-400">{{ $s->callingstationid }}</p>
                </td>
                <td class="px-4 py-2.5 font-mono text-[11px]">{{ $s->nasipaddress }}</td>
                <td class="px-4 py-2.5 text-[11px]">{{ gmdate('H:i:s', (int) $s->acctsessiontime) }}</td>
                <td class="px-4 py-2.5 text-[11px]">{{ number_format(($s->acctoutputoctets ?? 0) / 1048576, 0) }} MB / {{ number_format(($s->acctinputoctets ?? 0) / 1048576, 0) }} MB</td>
                <td class="px-4 py-2.5 text-right">
                  <form method="POST" action="{{ route('noc.disconnect') }}">
                    @csrf
                    <input type="hidden" name="username" value="{{ $s->username }}" />
                    <input type="hidden" name="nas_ip" value="{{ $s->nasipaddress }}" />
                    <input type="hidden" name="session_id" value="{{ $s->acctsessionid }}" />
                    <button type="submit" class="rounded-lg border border-red-200 px-2 py-1 text-[11px] font-semibold text-red-600 hover:bg-red-50">Kick</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">Tidak ada sesi online.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- STATUS ROUTER & LOG RADPOSTAUTH -->
  <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
      <div class="mb-3 flex items-center justify-between">
        <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Status Router NAS &amp; POP</h3>
        <a href="{{ route('infrastructure.index') }}" class="text-xs font-semibold text-amber-700 dark:text-amber-400">Kelola Infrastruktur</a>
      </div>
      <div class="space-y-2">
        @forelse($routersWithSessions as $router)
          <div class="flex items-center justify-between rounded-xl border px-3.5 py-2.5 text-xs {{ $router->status !== 'normal' ? 'border-amber-200 bg-amber-50/50 dark:border-amber-500/30 dark:bg-amber-500/10' : 'border-slate-100 bg-slate-50/60 dark:border-slate-800 dark:bg-slate-800/40' }}">
            <div>
              <p class="font-semibold text-slate-800 dark:text-slate-100">{{ $router->name }} ({{ $router->pop?->name }})</p>
              <p class="text-[11px] text-slate-400">IP {{ $router->nas_ip }} · {{ $router->active_sessions_count }} sesi · Latency {{ $router->auth_latency_ms }} ms</p>
            </div>
            <span class="font-semibold {{ $router->status === 'normal' ? 'text-emerald-600' : 'text-orange-600' }}">{{ ucfirst($router->status) }}</span>
          </div>
        @empty
          <p class="py-4 text-center text-xs text-slate-400">Belum ada router MikroTik terdaftar. Tambahkan di menu <a href="{{ route('infrastructure.index') }}" class="font-semibold text-amber-700 underline">Router NAS</a>.</p>
        @endforelse
      </div>
    </div>

    <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
      <div class="mb-3 flex items-center justify-between">
        <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Log Autentikasi Terbaru (<code>radpostauth</code>)</h3>
        <a href="{{ route('noc.index') }}" class="text-xs font-semibold text-amber-700 dark:text-amber-400">Buka Konsol NOC</a>
      </div>
      <div class="divide-y divide-slate-100 text-xs dark:divide-slate-800">
        @forelse($recentAuthLogs as $log)
          <div class="flex items-center justify-between py-2 first:pt-0 last:pb-0">
            <div>
              <p class="font-mono font-semibold text-slate-800 dark:text-slate-100">{{ $log->username }}</p>
              <p class="text-[11px] text-slate-400">{{ $log->authdate?->diffForHumans() }}</p>
            </div>
            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $log->reply === 'Access-Accept' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-300' }}">
              {{ $log->reply }}
            </span>
          </div>
        @empty
          <p class="py-4 text-center text-xs text-slate-400">Belum ada log autentikasi RADIUS (menunggu koneksi MikroTik).</p>
        @endforelse
      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script>
    new Chart(document.getElementById('growthChart'), {
      type: 'bar',
      data: {
        labels: @json($chartLabels),
        datasets: [
          {
            label: 'Pendapatan (Rp Juta)',
            data: @json($chartRevenue),
            backgroundColor: 'rgba(245, 158, 11, 0.75)',
            borderRadius: 6,
            yAxisID: 'y',
          },
          {
            label: 'Total Pelanggan',
            data: @json($chartCustomers),
            type: 'line',
            borderColor: '#0f172a',
            backgroundColor: '#0f172a',
            tension: 0.35,
            yAxisID: 'y1',
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } },
        scales: {
          y: { beginAtZero: true, grid: { color: 'rgba(148,163,184,0.15)' } },
          y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } }
        }
      }
    });
  </script>
@endsection
