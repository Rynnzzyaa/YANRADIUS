<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Masuk — ISP Billing &amp; RADIUS Management System</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F4F7FA] p-4 text-slate-800">
  <div class="w-full max-w-md space-y-5">
    <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
      <div class="flex items-center gap-3">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-500 font-bold text-slate-950 shadow-sm">NL</div>
        <div>
          <h1 class="text-base font-bold text-slate-900">NusaLink Core</h1>
          <p class="text-xs text-slate-500">ISP Billing &amp; FreeRADIUS Management System</p>
        </div>
      </div>

      @if($errors->any())
        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-700">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('login.post') }}" class="mt-6 space-y-4">
        @csrf
        <div>
          <label class="block text-xs font-semibold text-slate-700">Email Operator</label>
          <input type="email" name="email" value="{{ old('email', 'admin@nusalink.net.id') }}" required class="mt-1.5 h-10 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-sm focus:border-amber-400 focus:bg-white focus:outline-none" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700">Password</label>
          <input type="password" name="password" value="password123" required class="mt-1.5 h-10 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-sm focus:border-amber-400 focus:bg-white focus:outline-none" />
        </div>
        <button type="submit" class="h-10 w-full rounded-xl bg-amber-400 text-sm font-bold text-slate-950 transition hover:bg-amber-500">Masuk ke Sistem</button>
      </form>
    </div>

    <!-- Quick Demo Role Login -->
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
      <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Masuk Cepat (Demo Multi-Role)</p>
      <div class="mt-3 space-y-2">
        @foreach($demoUsers as $u)
          <form method="POST" action="{{ route('login.quick') }}">
            @csrf
            <input type="hidden" name="user_id" value="{{ $u->id }}" />
            <button type="submit" class="flex w-full items-center justify-between rounded-xl border border-slate-200 px-3.5 py-2.5 text-left text-xs transition hover:border-amber-300 hover:bg-amber-50/60">
              <div>
                <p class="font-semibold text-slate-900">{{ $u->name }}</p>
                <p class="text-[11px] text-slate-400">{{ $u->email }}</p>
              </div>
              <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-semibold text-amber-900">{{ $u->roleLabel() }}</span>
            </button>
          </form>
        @endforeach
      </div>
    </div>
  </div>
</body>
</html>
