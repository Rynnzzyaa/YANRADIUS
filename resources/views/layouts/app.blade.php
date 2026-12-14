<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $pageTitle ?? 'Dasbor' }} — ISP Billing &amp; RADIUS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
        },
      },
    };
  </script>
  <style>
    .sidebar-scroll::-webkit-scrollbar { width: 5px; }
    .sidebar-scroll::-webkit-scrollbar-thumb { background-color: rgba(148, 163, 184, 0.35); border-radius: 9999px; }
    .sidebar-collapsed .nav-text, .sidebar-collapsed .nav-group-label, .sidebar-collapsed .brand-text, .sidebar-collapsed .nav-badge, .sidebar-collapsed .collapse-label { display: none; }
    .sidebar-collapsed .nav-item { justify-content: center; padding-left: 0.75rem; padding-right: 0.75rem; }
    .sidebar-collapsed .brand-wrap { justify-content: center; padding-left: 0.75rem; padding-right: 0.75rem; }
    .sidebar-collapsed .collapse-btn { justify-content: center; }
    .sidebar-collapsed .collapse-icon { transform: rotate(180deg); }
  </style>
</head>
<body class="bg-[#F4F7FA] text-slate-800 antialiased transition-colors duration-200 dark:bg-slate-950 dark:text-slate-100 font-sans">

  <div id="mobile-backdrop" class="fixed inset-0 z-30 hidden bg-slate-900/40 backdrop-blur-[1px] lg:hidden" onclick="toggleMobileSidebar(false)"></div>

  <!-- SIDEBAR KIRI (FIXED) -->
  <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-slate-200/90 bg-white transition-all duration-200 ease-out lg:translate-x-0 dark:border-slate-800 dark:bg-slate-900">
    <div class="brand-wrap flex h-16 shrink-0 items-center gap-3 border-b border-slate-100 px-5 dark:border-slate-800">
      <a href="{{ route('dashboard') }}" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-500 text-slate-950 shadow-sm shadow-amber-500/20">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 12.55a11 11 0 0 1 14.08 0" /><path d="M8.53 16.11a6 6 0 0 1 6.95 0" />
          <circle cx="12" cy="19.5" r="1.2" fill="currentColor" stroke="none" /><path d="M1.42 9a16 16 0 0 1 21.16 0" />
        </svg>
      </a>
      <div class="brand-text min-w-0">
        <div class="flex items-center gap-1.5">
          <span class="truncate text-sm font-bold tracking-tight text-slate-900 dark:text-white">NusaLink</span>
          <span class="rounded bg-amber-100 px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">RADIUS</span>
        </div>
        <p class="truncate text-[11px] font-medium text-slate-400 dark:text-slate-500">ISP Billing &amp; NOC Suite</p>
      </div>
    </div>

    @php
      $activeClass = 'border-amber-200/80 bg-amber-50/90 font-semibold text-amber-900 shadow-sm dark:border-amber-500/30 dark:bg-amber-500/15 dark:text-amber-200';
      $idleClass = 'border-transparent font-medium text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800/80 dark:hover:text-white';
    @endphp

    <nav class="sidebar-scroll flex-1 space-y-5 overflow-y-auto px-3 py-4">
      <div>
        <ul class="space-y-1">
          <li>
            <a href="{{ route('dashboard') }}" title="Dashboard" class="nav-item group flex items-center gap-3 rounded-xl border px-3 py-2.5 text-sm transition-colors {{ request()->routeIs('dashboard') ? $activeClass : $idleClass }}">
              <svg class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('dashboard') ? 'text-amber-600 dark:text-amber-400' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1.5" /><rect x="14" y="3" width="7" height="5" rx="1.5" /><rect x="14" y="12" width="7" height="9" rx="1.5" /><rect x="3" y="16" width="7" height="5" rx="1.5" /></svg>
              <span class="nav-text truncate">Dashboard</span>
            </a>
          </li>
        </ul>
      </div>

      <div>
        <p class="nav-group-label mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Pelanggan &amp; Layanan</p>
        <ul class="space-y-0.5">
          <li>
            <a href="{{ route('psb.index') }}" title="PSB & Prospek" class="nav-item group flex items-center justify-between rounded-xl border px-3 py-2 text-sm transition-colors {{ request()->routeIs('psb.*') ? $activeClass : $idleClass }}">
              <span class="flex min-w-0 items-center gap-3">
                <svg class="h-[18px] w-[18px] shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><line x1="19" y1="8" x2="19" y2="14" /><line x1="22" y1="11" x2="16" y2="11" /></svg>
                <span class="nav-text truncate">PSB &amp; Onboarding</span>
              </span>
              @if(($psbPendingCount ?? 0) > 0)
                <span class="nav-badge rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">{{ $psbPendingCount }}</span>
              @endif
            </a>
          </li>
          <li>
            <a href="{{ route('customers.index') }}" title="Pelanggan & Perangkat" class="nav-item group flex items-center gap-3 rounded-xl border px-3 py-2 text-sm transition-colors {{ request()->routeIs('customers.*') ? $activeClass : $idleClass }}">
              <svg class="h-[18px] w-[18px] shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M23 21v-2a4 4 0 0 0-3-3.87" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /></svg>
              <span class="nav-text truncate">Pelanggan &amp; CRM</span>
            </a>
          </li>
          <li>
            <a href="{{ route('billing.index') }}" title="Billing & Piutang" class="nav-item group flex items-center gap-3 rounded-xl border px-3 py-2 text-sm transition-colors {{ request()->routeIs('billing.*') ? $activeClass : $idleClass }}">
              <svg class="h-[18px] w-[18px] shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="2" y="5" width="20" height="14" rx="2" /><line x1="2" y1="10" x2="22" y2="10" /></svg>
              <span class="nav-text truncate">Billing &amp; Auto-Isolir</span>
            </a>
          </li>
          <li>
            <a href="{{ route('packages.index') }}" title="Paket & Profil RADIUS" class="nav-item group flex items-center gap-3 rounded-xl border px-3 py-2 text-sm transition-colors {{ request()->routeIs('packages.*') ? $activeClass : $idleClass }}">
              <svg class="h-[18px] w-[18px] shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" /><path d="m3.3 7 8.7 5 8.7-5" /><path d="M12 22V12" /></svg>
              <span class="nav-text truncate">Paket &amp; Profil RADIUS</span>
            </a>
          </li>
          <li>
            <a href="{{ route('hotspot.index') }}" title="Hotspot Voucher" class="nav-item group flex items-center gap-3 rounded-xl border px-3 py-2 text-sm transition-colors {{ request()->routeIs('hotspot.*') ? $activeClass : $idleClass }}">
              <svg class="h-[18px] w-[18px] shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 20h.01" /><path d="M8.5 16.429a5 5 0 0 1 7 0" /><path d="M5 12.859a10 10 0 0 1 14 0" /><path d="M2 8.82a15 15 0 0 1 20 0" /></svg>
              <span class="nav-text truncate">Hotspot Voucher</span>
            </a>
          </li>
          <li>
            <a href="{{ route('tickets.index') }}" title="Tickets & Helpdesk" class="nav-item group flex items-center justify-between rounded-xl border px-3 py-2 text-sm transition-colors {{ request()->routeIs('tickets.*') ? $activeClass : $idleClass }}">
              <span class="flex min-w-0 items-center gap-3">
                <svg class="h-[18px] w-[18px] shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" /></svg>
                <span class="nav-text truncate">Tickets &amp; Helpdesk</span>
              </span>
              @if(($openTicketCount ?? 0) > 0)
                <span class="nav-badge rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">{{ $openTicketCount }}</span>
              @endif
            </a>
          </li>
        </ul>
      </div>

      <div>
        <p class="nav-group-label mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Jaringan &amp; Sistem</p>
        <ul class="space-y-0.5">
          <li>
            <a href="{{ route('infrastructure.index') }}" title="Router NAS, OLT & ODP" class="nav-item group flex items-center gap-3 rounded-xl border px-3 py-2 text-sm transition-colors {{ request()->routeIs('infrastructure.*') ? $activeClass : $idleClass }}">
              <svg class="h-[18px] w-[18px] shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="2" y="2" width="20" height="8" rx="2" /><rect x="2" y="14" width="20" height="8" rx="2" /><line x1="6" y1="6" x2="6.01" y2="6" /><line x1="6" y1="18" x2="6.01" y2="18" /></svg>
              <span class="nav-text truncate">Router NAS, OLT &amp; ODP</span>
            </a>
          </li>
          <li>
            <a href="{{ route('noc.index') }}" title="Konsol NOC" class="nav-item group flex items-center justify-between rounded-xl border px-3 py-2 text-sm transition-colors {{ request()->routeIs('noc.*') ? $activeClass : $idleClass }}">
              <span class="flex min-w-0 items-center gap-3">
                <svg class="h-[18px] w-[18px] shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M22 12h-4l-3 9L9 3l-3 9H2" /></svg>
                <span class="nav-text truncate">Konsol NOC &amp; Log</span>
              </span>
              @if(isset($activeIncidents) && $activeIncidents->count() > 0)
                <span class="nav-badge h-2 w-2 rounded-full bg-red-500"></span>
              @endif
            </a>
          </li>
          @if(auth()->user()?->role === 'super_admin')
            <li>
              <a href="{{ route('settings.index') }}" title="Pengaturan & Role" class="nav-item group flex items-center gap-3 rounded-xl border px-3 py-2 text-sm transition-colors {{ request()->routeIs('settings.*') ? $activeClass : $idleClass }}">
                <svg class="h-[18px] w-[18px] shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="3" /><path d="M12 2v2" /><path d="M12 20v2" /><path d="m4.93 4.93 1.41 1.41" /><path d="m17.66 17.66 1.41 1.41" /><path d="M2 12h2" /><path d="M20 12h2" /></svg>
                <span class="nav-text truncate">Pengaturan, WA &amp; Role</span>
              </a>
            </li>
          @endif
        </ul>
      </div>
    </nav>

    <div class="shrink-0 border-t border-slate-100 p-3 dark:border-slate-800">
      <button type="button" onclick="toggleCollapseSidebar()" class="collapse-btn hidden w-full items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-medium text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-800 lg:flex dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200">
        <svg class="collapse-icon h-4 w-4 shrink-0 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6" /></svg>
        <span class="collapse-label truncate">Ciutkan Sidebar</span>
      </button>
      <button type="button" onclick="toggleMobileSidebar(false)" class="flex w-full items-center justify-center gap-2 rounded-xl bg-slate-100 px-3 py-2 text-xs font-medium text-slate-600 lg:hidden dark:bg-slate-800 dark:text-slate-300">Tutup Menu</button>
    </div>
  </aside>

  <!-- SHELL UTAMA -->
  <div id="main-shell" class="min-h-screen transition-all duration-200 ease-out lg:pl-64">
    <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200/80 bg-white/95 px-4 backdrop-blur-md sm:px-6 lg:px-8 dark:border-slate-800 dark:bg-slate-900/95">
      <div class="flex items-center gap-3">
        <button type="button" onclick="toggleMobileSidebar(true)" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 lg:hidden dark:border-slate-700 dark:text-slate-300">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6" /><line x1="3" y1="12" x2="21" y2="12" /><line x1="3" y1="18" x2="21" y2="18" /></svg>
        </button>
        <h1 class="text-base font-semibold tracking-tight text-slate-900 sm:text-lg dark:text-white">{{ $pageTitle ?? 'Dasbor' }}</h1>
      </div>

      <div class="flex items-center gap-2.5 sm:gap-3">
        <form method="GET" action="{{ request()->routeIs('customers.*') ? route('customers.index') : route('dashboard') }}" class="relative">
          <select id="pop-filter" name="pop" onchange="this.form.submit()" class="h-9 appearance-none rounded-xl border border-slate-200 bg-slate-50/70 pl-3 pr-8 text-xs font-medium text-slate-700 focus:border-amber-400 focus:outline-none sm:text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
            <option value="all" {{ request('pop', 'all') === 'all' ? 'selected' : '' }}>Semua Lokasi / POP</option>
            @foreach($globalPops ?? [] as $pop)
              <option value="{{ $pop->code }}" {{ request('pop') === $pop->code ? 'selected' : '' }}>{{ $pop->name }}</option>
            @endforeach
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-2.5 flex items-center text-slate-400">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6" /></svg>
          </div>
        </form>

        <button type="button" onclick="toggleTheme()" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-amber-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300" title="Toggle Terang / Gelap">
          <svg id="icon-sun" class="hidden h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4" /><path d="M12 2v2" /><path d="M12 20v2" /><path d="m4.93 4.93 1.41 1.41" /><path d="m17.66 17.66 1.41 1.41" /><path d="M2 12h2" /><path d="M20 12h2" /></svg>
          <svg id="icon-moon" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" /></svg>
        </button>

        @php
          $op = auth()->user() ?? ($currentOperator ?? null);
          $opName = $op?->name ?? 'Raka Pratama';
          $opRole = method_exists($op, 'roleLabel') ? $op->roleLabel() : 'Super Admin';
          $initials = collect(explode(' ', $opName))->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode('');
        @endphp
        <div class="flex items-center gap-2 rounded-xl border border-slate-200/80 bg-white py-1 pl-1.5 pr-2.5 dark:border-slate-700 dark:bg-slate-800">
          <div class="relative flex h-7 w-7 items-center justify-center rounded-lg bg-amber-400 text-xs font-bold text-slate-950">
            {{ $initials }}
            <span class="absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full border-2 border-white bg-emerald-500 dark:border-slate-800"></span>
          </div>
          <div class="hidden text-left sm:block">
            <p class="text-xs font-semibold leading-none text-slate-800 dark:text-slate-100">{{ $opName }}</p>
            <p class="mt-0.5 text-[10px] font-medium leading-none text-slate-400">{{ $opRole }}</p>
          </div>
          <form method="POST" action="{{ route('logout') }}" class="ml-1">
            @csrf
            <button type="submit" title="Keluar" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-red-600 dark:hover:bg-slate-700">
              <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" /><polyline points="16 17 21 12 16 7" /><line x1="21" y1="12" x2="9" y2="12" /></svg>
            </button>
          </form>
        </div>
      </div>
    </header>

    @if(isset($activeIncidents) && $activeIncidents->count() > 0)
      <div id="noc-alert-banner" class="border-b border-red-200/80 bg-red-50/90 px-4 py-2.5 text-red-900 sm:px-6 lg:px-8 dark:border-red-900/60 dark:bg-red-950/45 dark:text-red-200">
        <div class="mx-auto flex max-w-[1440px] flex-wrap items-center justify-between gap-2 text-xs sm:text-[13px]">
          <div class="flex items-center gap-2.5">
            <span class="relative flex h-2.5 w-2.5 shrink-0">
              <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-75"></span>
              <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-red-500"></span>
            </span>
            <p><span class="font-semibold text-red-700 dark:text-red-300">{{ $activeIncidents->count() }} Insiden NOC Aktif:</span> {{ $activeIncidents->pluck('title')->implode(' · ') }}</p>
          </div>
          <div class="flex items-center gap-3">
            <a href="{{ route('noc.index') }}" class="font-semibold text-red-700 underline underline-offset-4 hover:text-red-900 dark:text-red-300">Buka Konsol NOC &rarr;</a>
            <button type="button" onclick="document.getElementById('noc-alert-banner').classList.add('hidden')" class="text-red-400 hover:text-red-700">&times;</button>
          </div>
        </div>
      </div>
    @endif

    <main class="mx-auto max-w-[1440px] space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-7">
      @if(session('success'))
        <div class="flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/15 dark:text-emerald-300">
          <span>{{ session('success') }}</span>
          <button type="button" onclick="this.parentElement.remove()">&times;</button>
        </div>
      @endif
      @if(session('error'))
        <div class="flex items-center justify-between rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-800 dark:border-red-500/30 dark:bg-red-500/15 dark:text-red-300">
          <span>{{ session('error') }}</span>
          <button type="button" onclick="this.parentElement.remove()">&times;</button>
        </div>
      @endif
      @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800 dark:border-red-500/30 dark:bg-red-500/15 dark:text-red-300">
          <ul class="list-disc pl-4 space-y-0.5">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  <script>
    let isCollapsed = false;
    function toggleCollapseSidebar() {
      const sidebar = document.getElementById('sidebar');
      const shell = document.getElementById('main-shell');
      isCollapsed = !isCollapsed;
      sidebar.classList.toggle('sidebar-collapsed', isCollapsed);
      sidebar.classList.toggle('lg:w-20', isCollapsed);
      sidebar.classList.toggle('w-64', !isCollapsed);
      shell.classList.toggle('lg:pl-20', isCollapsed);
      shell.classList.toggle('lg:pl-64', !isCollapsed);
    }
    function toggleMobileSidebar(open) {
      document.getElementById('sidebar').classList.toggle('-translate-x-full', !open);
      document.getElementById('mobile-backdrop').classList.toggle('hidden', !open);
    }
    function syncThemeIcons() {
      const isDark = document.documentElement.classList.contains('dark');
      document.getElementById('icon-sun').classList.toggle('hidden', !isDark);
      document.getElementById('icon-moon').classList.toggle('hidden', isDark);
    }
    function toggleTheme() {
      const nextDark = !document.documentElement.classList.contains('dark');
      document.documentElement.classList.toggle('dark', nextDark);
      try { localStorage.setItem('nusalink-theme', nextDark ? 'dark' : 'light'); } catch (_) {}
      syncThemeIcons();
    }
    (function () {
      try { if (localStorage.getItem('nusalink-theme') === 'dark') document.documentElement.classList.add('dark'); } catch (_) {}
      syncThemeIcons();
    })();
  </script>
</body>
</html>
