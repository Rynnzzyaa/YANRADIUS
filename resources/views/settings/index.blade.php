@extends('layouts.app')

@section('content')
  <div>
    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Pengaturan Sistem, Template WhatsApp &amp; Role User</h2>
    <p class="text-xs text-slate-500 dark:text-slate-400">Kelola identitas perusahaan, format pesan WhatsApp otomatis, serta hak akses role (Super Admin, NOC/Teknisi, Kasir/Billing).</p>
  </div>

  <!-- Pengaturan Umum -->
  <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <h3 class="mb-3 text-sm font-semibold text-slate-900 dark:text-white">Identitas Perusahaan &amp; Billing Default</h3>
    <form method="POST" action="{{ route('settings.general') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
      @csrf
      <div>
        <label class="text-[11px] text-slate-400">Nama Perusahaan ISP</label>
        <input type="text" name="company_name" value="{{ $settings['company_name'] ?? '' }}" required class="mt-1 h-9 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      </div>
      <div>
        <label class="text-[11px] text-slate-400">Telepon / CS WhatsApp</label>
        <input type="text" name="company_phone" value="{{ $settings['company_phone'] ?? '' }}" required class="mt-1 h-9 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      </div>
      <div>
        <label class="text-[11px] text-slate-400">PPN Default (%)</label>
        <input type="number" step="0.1" name="default_ppn_percent" value="{{ $settings['default_ppn_percent'] ?? 11 }}" required class="mt-1 h-9 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      </div>
      <div class="lg:col-span-2">
        <label class="text-[11px] text-slate-400">Alamat Kantor</label>
        <input type="text" name="company_address" value="{{ $settings['company_address'] ?? '' }}" required class="mt-1 h-9 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      </div>
      <div>
        <label class="text-[11px] text-slate-400">URL Halaman Isolir</label>
        <div class="mt-1 flex gap-2">
          <input type="url" name="isolir_redirect_url" value="{{ $settings['isolir_redirect_url'] ?? 'http://isolir.nusalink.net.id' }}" required class="h-9 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
          <button type="submit" class="h-9 rounded-xl bg-amber-400 px-4 text-xs font-semibold text-slate-950 hover:bg-amber-500">Simpan</button>
        </div>
      </div>
    </form>
  </div>

  <!-- Template Pesan WhatsApp -->
  <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Template Pesan WhatsApp Otomatis</h3>
    <p class="mt-0.5 text-xs text-slate-400">Variabel dinamis yang tersedia: <code>{nama}</code>, <code>{paket}</code>, <code>{nominal}</code>, <code>{jatuh_tempo}</code>, <code>{invoice}</code>, <code>{username}</code>.</p>
    <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
      @foreach($templates as $tpl)
        <form method="POST" action="{{ route('settings.whatsapp', $tpl) }}" class="rounded-xl border border-slate-100 bg-slate-50/60 p-4 dark:border-slate-800 dark:bg-slate-800/40">
          @csrf
          <div class="mb-2 flex items-center justify-between">
            <span class="text-xs font-bold text-slate-800 dark:text-slate-100">{{ $tpl->name }} <code class="text-[10px] text-slate-400">({{ $tpl->key }})</code></span>
            <label class="flex items-center gap-1.5 text-[11px]">
              <input type="checkbox" name="is_active" value="1" {{ $tpl->is_active ? 'checked' : '' }} /> Aktif
            </label>
          </div>
          <textarea name="body" rows="4" class="w-full rounded-xl border border-slate-200 bg-white p-2.5 text-xs dark:border-slate-700 dark:bg-slate-900">{{ $tpl->body }}</textarea>
          <button type="submit" class="mt-2 rounded-lg bg-slate-900 px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-slate-800 dark:bg-amber-400 dark:text-slate-950">Simpan Template</button>
        </form>
      @endforeach
    </div>
  </div>

  <!-- Manajemen User & Role -->
  <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <h3 class="mb-3 text-sm font-semibold text-slate-900 dark:text-white">Manajemen Operator &amp; Hak Akses Role</h3>
    <form method="POST" action="{{ route('settings.users.store') }}" class="mb-4 grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-6">
      @csrf
      <input type="text" name="name" required placeholder="Nama Operator" class="h-9 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="email" name="email" required placeholder="Email Login" class="h-9 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <select name="role" class="h-9 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
        <option value="noc_teknisi">NOC / Teknisi</option>
        <option value="kasir_billing">Kasir / Admin Billing</option>
        <option value="super_admin">Super Admin</option>
      </select>
      <input type="text" name="shift_name" value="Shift Pagi" required class="h-9 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <input type="text" name="shift_hours" value="08:00 – 17:00 WIB" required class="h-9 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
      <div class="flex gap-2">
        <input type="password" name="password" required placeholder="Password" class="h-9 min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs dark:border-slate-700 dark:bg-slate-800" />
        <button type="submit" class="h-9 rounded-xl bg-amber-400 px-3 text-xs font-semibold text-slate-950">+ User</button>
      </div>
    </form>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-slate-100 text-[11px] uppercase text-slate-400 dark:border-slate-800">
          <tr><th class="py-2">Nama</th><th class="py-2">Email</th><th class="py-2">Shift</th><th class="py-2">Role</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          @foreach($users as $u)
            <tr>
              <td class="py-2.5 font-semibold">{{ $u->name }}</td>
              <td class="py-2.5 font-mono text-[11px]">{{ $u->email }}</td>
              <td class="py-2.5">{{ $u->shift_name }} ({{ $u->shift_hours }})</td>
              <td class="py-2.5">
                <form method="POST" action="{{ route('settings.users.role', $u) }}">
                  @csrf @method('PATCH')
                  <select name="role" onchange="this.form.submit()" class="h-7 rounded-lg border border-slate-200 bg-slate-50 px-2 text-[11px] dark:border-slate-700 dark:bg-slate-800">
                    <option value="super_admin" {{ $u->role === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    <option value="noc_teknisi" {{ $u->role === 'noc_teknisi' ? 'selected' : '' }}>NOC / Teknisi</option>
                    <option value="kasir_billing" {{ $u->role === 'kasir_billing' ? 'selected' : '' }}>Kasir / Admin Billing</option>
                  </select>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
