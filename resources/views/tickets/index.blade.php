@extends('layouts.app')

@section('content')
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h2 class="text-xl font-bold text-slate-900 dark:text-white">Tiket Gangguan, Prospek PSB &amp; Helpdesk</h2>
      <p class="text-xs text-slate-500 dark:text-slate-400">Antrean teknis dan pemasangan baru (PSB) per lokasi POP.</p>
    </div>
    <div class="flex flex-wrap gap-2">
      @foreach(['all' => 'Semua', 'gangguan' => 'Gangguan', 'psb' => 'PSB / Prospek', 'billing' => 'Billing', 'abuse' => 'Abuse'] as $key => $label)
        <a href="{{ route('tickets.index', ['category' => $key]) }}" class="rounded-xl border px-3 py-1.5 text-xs font-semibold {{ $category === $key ? 'border-amber-300 bg-amber-50 text-amber-900 dark:border-amber-500/40 dark:bg-amber-500/15 dark:text-amber-200' : 'border-slate-200 bg-white text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
          {{ $label }}
        </a>
      @endforeach
    </div>
  </div>

  <!-- Buat Tiket Baru -->
  <div class="rounded-2xl border border-slate-200/85 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <h3 class="mb-3 text-sm font-semibold text-slate-900 dark:text-white">Buat Tiket / Prospek Baru</h3>
    <form method="POST" action="{{ route('tickets.store') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
      @csrf
      <select name="pop_id" required class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
        @foreach($pops as $pop)
          <option value="{{ $pop->id }}">{{ $pop->name }}</option>
        @endforeach
      </select>
      <select name="customer_id" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
        <option value="">-- Pelanggan (Opsional) --</option>
        @foreach($customers as $c)
          <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->username }})</option>
        @endforeach
      </select>
      <input type="text" name="title" required placeholder="Judul Gangguan / PSB *" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs lg:col-span-2 dark:border-slate-700 dark:bg-slate-800" />
      <select name="category" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-xs dark:border-slate-700 dark:bg-slate-800">
        <option value="gangguan">Gangguan</option>
        <option value="psb">PSB / Prospek</option>
        <option value="billing">Billing</option>
        <option value="abuse">Abuse &amp; Anomali</option>
      </select>
      <div class="flex gap-2">
        <select name="priority" class="h-9 rounded-xl border border-slate-200 bg-slate-50/70 px-2 text-xs dark:border-slate-700 dark:bg-slate-800">
          <option value="medium">Medium</option>
          <option value="high">High</option>
          <option value="critical">Critical</option>
          <option value="low">Low</option>
        </select>
        <button type="submit" class="h-9 flex-1 rounded-xl bg-amber-400 px-3 text-xs font-semibold text-slate-950 hover:bg-amber-500">+ Buat</button>
      </div>
    </form>
  </div>

  <!-- Daftar Tiket -->
  <div class="overflow-hidden rounded-2xl border border-slate-200/85 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:bg-slate-800/50 dark:text-slate-400">
          <tr>
            <th class="px-4 py-3">Kode</th>
            <th class="px-4 py-3">Judul &amp; Pelanggan</th>
            <th class="px-4 py-3">POP</th>
            <th class="px-4 py-3">Kategori / Prioritas</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3 text-right">Ubah Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          @forelse($tickets as $t)
            <tr>
              <td class="px-4 py-3 font-mono font-semibold text-slate-900 dark:text-white">{{ $t->ticket_code }}</td>
              <td class="px-4 py-3">
                <p class="font-semibold text-slate-800 dark:text-slate-100">{{ $t->title }}</p>
                <p class="text-[11px] text-slate-400">{{ $t->customer?->name ?? 'Umum' }} · {{ $t->assignee ?? 'Belum ditugaskan' }}</p>
              </td>
              <td class="px-4 py-3">{{ $t->pop?->name }}</td>
              <td class="px-4 py-3">{{ strtoupper($t->category) }} · <span class="font-semibold">{{ ucfirst($t->priority) }}</span></td>
              <td class="px-4 py-3">
                <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $t->status === 'resolved' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-amber-50 text-amber-800 dark:bg-amber-500/15 dark:text-amber-300' }}">
                  {{ strtoupper($t->status) }}
                </span>
              </td>
              <td class="px-4 py-3 text-right">
                <form method="POST" action="{{ route('tickets.status', $t) }}" class="inline-flex gap-1.5">
                  @csrf
                  @method('PATCH')
                  <select name="status" onchange="this.form.submit()" class="h-7 rounded-lg border border-slate-200 bg-slate-50 px-2 text-[11px] dark:border-slate-700 dark:bg-slate-800">
                    @foreach(['open', 'in_progress', 'scheduled', 'resolved'] as $st)
                      <option value="{{ $st }}" {{ $t->status === $st ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                    @endforeach
                  </select>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Tidak ada tiket.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
