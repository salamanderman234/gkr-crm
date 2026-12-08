@extends('layouts.app')

@section('title', 'Pengaturan Sistem — PT Gopala Kana Rasa')

@section('content')
@php $isAdmin = auth()->user()->isAdmin(); @endphp

<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Pengaturan Sistem</h1>
    </div>

    <!-- Tabs -->
    @php
        $tabs = [
            'company' => [
                'label' => 'Perusahaan & Invoice',
                'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
            ],
            'templates' => [
                'label' => 'Template WhatsApp',
                'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
            ],
            'master' => [
                'label' => 'Divisi, Kategori & Status',
                'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10',
            ],
            'users' => [
                'label' => 'Pengguna & Hak Akses',
                'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
            ],
        ];
    @endphp
    <div class="flex flex-wrap gap-1.5">
        @foreach($tabs as $k => $item)
            <a href="{{ route('settings.index', ['tab' => $k]) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded text-xs font-semibold transition {{ $tab === $k ? 'bg-emerald-800 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                </svg>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>

    @if($tab === 'company')
        <form method="POST" action="{{ route('settings.company') }}" class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-6 space-y-5 text-sm">
            @csrf
            <h2 class="font-bold text-base text-slate-800 pb-2 border-b border-slate-100">Identitas Perusahaan, Rekening Invoice &amp; Penomoran</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Perusahaan</label>
                    <input type="text" name="company_name" value="{{ $settings['company_name'] ?? '' }}" {{ $isAdmin ? '' : 'disabled' }} placeholder="PT Gopala Kana Rasa"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tagline</label>
                    <input type="text" name="company_tagline" value="{{ $settings['company_tagline'] ?? '' }}" {{ $isAdmin ? '' : 'disabled' }} placeholder="Natural Skincare & Maklon Partner"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Perusahaan</label>
                    <input type="text" name="company_address" value="{{ $settings['company_address'] ?? '' }}" {{ $isAdmin ? '' : 'disabled' }} placeholder="Alamat lengkap perusahaan"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Telepon</label>
                    <input type="text" name="company_phone" value="{{ $settings['company_phone'] ?? '' }}" {{ $isAdmin ? '' : 'disabled' }} placeholder="+62 361 ..."
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" name="company_email" value="{{ $settings['company_email'] ?? '' }}" {{ $isAdmin ? '' : 'disabled' }} placeholder="admin@perusahaan.co.id"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Bank (Invoice)</label>
                    <input type="text" name="bank_name" value="{{ $settings['bank_name'] ?? '' }}" {{ $isAdmin ? '' : 'disabled' }} placeholder="Bank Central Asia (BCA)"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Rekening</label>
                    <input type="text" name="bank_account_no" value="{{ $settings['bank_account_no'] ?? '' }}" {{ $isAdmin ? '' : 'disabled' }} placeholder="7720-8891-2345"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Atas Nama Rekening</label>
                    <input type="text" name="bank_account_name" value="{{ $settings['bank_account_name'] ?? '' }}" {{ $isAdmin ? '' : 'disabled' }} placeholder="PT Gopala Kana Rasa"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Default PPN (%)</label>
                    <input type="number" step="0.1" name="default_tax_percent" value="{{ $settings['default_tax_percent'] ?? '11' }}" {{ $isAdmin ? '' : 'disabled' }} placeholder="11"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Prefix Nomor Order</label>
                    <input type="text" name="order_prefix" value="{{ $settings['order_prefix'] ?? 'ORD' }}" {{ $isAdmin ? '' : 'disabled' }} placeholder="ORD"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Prefix Nomor Invoice</label>
                    <input type="text" name="invoice_prefix" value="{{ $settings['invoice_prefix'] ?? 'INV' }}" {{ $isAdmin ? '' : 'disabled' }} placeholder="INV"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pengingat Deadline SLA</label>
                    <select name="sla_reminder_enabled" {{ $isAdmin ? '' : 'disabled' }}
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 bg-white focus:border-emerald-700 focus:outline-none">
                        <option value="1" {{ ($settings['sla_reminder_enabled'] ?? '1') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ ($settings['sla_reminder_enabled'] ?? '1') === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ambang Pengingat SLA (Hari Sebelum Target)</label>
                    <input type="number" min="0" max="30" name="sla_reminder_days" value="{{ $settings['sla_reminder_days'] ?? '2' }}" {{ $isAdmin ? '' : 'disabled' }} placeholder="2"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
            </div>
            @if($isAdmin)
                <div class="pt-3 border-t border-slate-100 flex justify-end">
                    <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold shadow-sm transition">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                        </svg>
                        <span>Simpan Pengaturan</span>
                    </button>
                </div>
            @endif
        </form>
    @elseif($tab === 'templates')
        <div class="space-y-4">
            <div class="bg-sky-50 border-l-4 border-sky-600 border-y border-r border-sky-200 px-4 py-3 text-xs text-sky-900">
                Variabel yang didukung: <code>[Nama Pelanggan]</code>, <code>[Nomor Order]</code>, <code>[Nama Order]</code>, <code>[Status]</code>, <code>[Nama Item]</code>, <code>[Nomor Invoice]</code>, <code>[Total Tagihan]</code>.
            </div>
            @foreach($templates as $tpl)
                <form method="POST" action="{{ route('settings.templates') }}" class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-5 space-y-3 text-sm">
                    @csrf
                    <input type="hidden" name="id" value="{{ $tpl->id }}">
                    <div class="text-xs font-bold uppercase text-emerald-800">Kode: {{ $tpl->code }}</div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Template</label>
                        <input type="text" name="name" value="{{ $tpl->name }}" {{ $isAdmin ? '' : 'disabled' }} placeholder="Nama template"
                               class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Isi Pesan</label>
                        <textarea name="body" rows="3" {{ $isAdmin ? '' : 'disabled' }} placeholder="Isi pesan WhatsApp"
                                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">{{ $tpl->body }}</textarea>
                    </div>
                    @if($isAdmin)
                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold">Simpan Template</button>
                        </div>
                    @endif
                </form>
            @endforeach
        </div>
    @elseif($tab === 'master')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <!-- Divisions -->
            <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-5 space-y-4">
                <h2 class="font-bold text-slate-800 text-sm">Divisi Operasional</h2>
                <ul class="divide-y divide-slate-100 text-xs">
                    @foreach($divisions as $div)
                        <li class="py-2 flex justify-between items-center">
                            <span class="font-medium text-slate-800">{{ $div->name }}</span>
                            <span class="px-2 py-0.5 rounded {{ $div->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $div->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </li>
                    @endforeach
                </ul>
                @if($isAdmin)
                    <form method="POST" action="{{ route('settings.divisions') }}" class="pt-3 border-t border-slate-100 flex gap-2 text-xs">
                        @csrf
                        <input type="text" name="name" required placeholder="Nama Divisi Baru" class="flex-1 rounded border border-slate-300 px-3 py-2">
                        <button type="submit" class="px-3.5 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold">Tambah</button>
                    </form>
                @endif
            </div>

            <!-- Categories -->
            <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-5 space-y-4">
                <h2 class="font-bold text-slate-800 text-sm">Kategori Order &amp; Item</h2>
                <ul class="divide-y divide-slate-100 text-xs">
                    @foreach($categories as $cat)
                        <li class="py-2 flex justify-between items-center">
                            <div>
                                <div class="font-medium text-slate-800">{{ $cat->name }}</div>
                                <div class="text-[10px] text-slate-400">Default: {{ $cat->defaultDivision?->name ?? '-' }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded {{ $cat->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </li>
                    @endforeach
                </ul>
                @if($isAdmin)
                    <form method="POST" action="{{ route('settings.categories') }}" class="pt-3 border-t border-slate-100 space-y-2 text-xs">
                        @csrf
                        <input type="text" name="name" required placeholder="Nama Kategori Baru" class="w-full rounded border border-slate-300 px-3 py-2">
                        <select name="default_division_id" class="w-full rounded border border-slate-300 px-3 py-2 bg-white">
                            <option value="">-- Divisi Bawaan (Opsional) --</option>
                            @foreach($divisions as $div)
                                <option value="{{ $div->id }}">{{ $div->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold">Tambah Kategori</button>
                    </form>
                @endif
            </div>

            <!-- Item Statuses -->
            <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-5 space-y-4">
                <h2 class="font-bold text-slate-800 text-sm">Master Status Item</h2>
                <ul class="divide-y divide-slate-100 text-xs">
                    @foreach($itemStatuses as $st)
                        <li class="py-2 flex justify-between items-center">
                            <span>{{ $st->sort_order }}. <strong>{{ $st->name }}</strong></span>
                            @if($st->is_terminal_done)
                                <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-semibold">Terminal Selesai</span>
                            @elseif($st->is_terminal_cancelled)
                                <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 text-[10px] font-semibold">Terminal Batal</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
                @if($isAdmin)
                    <form method="POST" action="{{ route('settings.item-statuses') }}" class="pt-3 border-t border-slate-100 space-y-2 text-xs">
                        @csrf
                        <input type="text" name="name" required placeholder="Nama Status Baru" class="w-full rounded border border-slate-300 px-3 py-2">
                        <input type="number" name="sort_order" min="1" placeholder="Urutan (optional)" class="w-full rounded border border-slate-300 px-3 py-2">
                        <button type="submit" class="w-full py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold">Tambah Status</button>
                    </form>
                @endif
            </div>
        </div>
    @elseif($tab === 'users')
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h2 class="text-lg font-bold text-slate-800">Daftar Pengguna Internal</h2>
                @if($isAdmin)
                    <a href="{{ route('settings.users.create') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold shadow-sm transition">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                        </svg>
                        <span>Tambah Pengguna</span>
                    </a>
                @endif
            </div>

            <div class="bg-white rounded-md border border-slate-200 shadow-sm">
                <div class="p-3 sm:p-4 space-y-4">
                    <form method="GET" action="{{ route('settings.index') }}"
                          class="flex flex-col md:flex-row md:items-center justify-between gap-3 text-sm text-slate-600">
                        <input type="hidden" name="tab" value="users">
                        <div class="flex items-center gap-2">
                            <span>Tampilkan</span>
                            <select name="per_page" onchange="this.form.submit()"
                                    class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">
                                @foreach([10, 25, 50] as $opt)
                                    <option value="{{ $opt }}" {{ $perPage === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            <span>data</span>
                        </div>

                        <div class="flex items-center gap-2 w-full md:w-auto">
                            <label for="q" class="text-sm font-medium text-slate-600 shrink-0">Cari:</label>
                            <input id="q" type="text" name="q" value="{{ $q }}"
                                   placeholder="Nama, email, peran, atau divisi..."
                                   class="flex-1 min-w-0 md:w-80 rounded border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:border-emerald-700 focus:outline-none">
                            @if($q !== '')
                                <a href="{{ route('settings.index', ['tab' => 'users', 'per_page' => $perPage]) }}"
                                   class="shrink-0 px-3 py-1.5 rounded border border-slate-300 text-sm text-slate-600 hover:bg-slate-100 transition">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>

                    <div class="overflow-x-auto border border-slate-200 rounded">
                        <table class="w-full text-sm text-left border-separate border-spacing-0">
                            <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-600">
                                <tr>
                                    <th class="px-3 py-2.5 sm:px-4 sm:py-3 w-12 text-center whitespace-nowrap border-b-2 border-r border-slate-200">No</th>
                                    <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[180px] border-b-2 border-r border-slate-200">Nama Lengkap</th>
                                    <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[180px] border-b-2 border-r border-slate-200">Email</th>
                                    <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Peran</th>
                                    <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Divisi</th>
                                    <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Status</th>
                                    @if($isAdmin)
                                        <th class="px-3 py-2.5 sm:px-4 sm:py-3 w-16 text-center whitespace-nowrap border-b-2 border-slate-200">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $index => $u)
                                    <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-emerald-50/30">
                                        <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-center text-slate-500 tabular-nums whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $users->firstItem() + $index }}</td>
                                        <td class="px-3 py-2.5 sm:px-4 sm:py-3 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                            <div class="font-semibold text-slate-900">{{ $u->full_name }}</div>
                                            @if($u->phone)
                                                <div class="text-xs text-slate-500">{{ $u->phone }}</div>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-slate-600 break-all sm:break-normal border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $u->email }}</td>
                                        <td class="px-3 py-2.5 sm:px-4 sm:py-3 font-medium text-slate-700 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $u->role?->name }}</td>
                                        <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-slate-600 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $u->division?->name ?? '-' }}</td>
                                        <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b {{ $isAdmin ? 'border-r' : '' }} border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                            <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold {{ $u->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                                {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        @if($isAdmin)
                                            <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-center whitespace-nowrap border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                                <button type="button"
                                                        onclick="toggleActionMenu('user-action-menu-{{ $u->id }}', this, event)"
                                                        class="p-1.5 rounded text-slate-500 hover:bg-slate-200/70 hover:text-slate-800 transition"
                                                        aria-label="Aksi">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                                    </svg>
                                                </button>
                                                <div id="user-action-menu-{{ $u->id }}"
                                                     class="action-menu hidden fixed w-36 rounded-md bg-white shadow-lg border border-slate-200 py-1 z-50 text-left">
                                                    <a href="{{ route('settings.users.edit', $u) }}"
                                                       class="flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100">
                                                        <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                        <span>Edit</span>
                                                    </a>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $isAdmin ? 7 : 6 }}" class="px-4 py-10 text-center text-slate-500">
                                            Belum ada data pengguna yang cocok.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @include('partials.pagination', ['paginator' => $users])
                </div>
            </div>
        </div>
    @endif
</div>

@if($tab === 'users')
    @push('scripts')
    <script>
        function toggleActionMenu(menuId, button, event) {
            event.stopPropagation();
            const menu = document.getElementById(menuId);
            const isHidden = menu.classList.contains('hidden');

            document.querySelectorAll('.action-menu').forEach(el => el.classList.add('hidden'));

            if (isHidden) {
                const rect = button.getBoundingClientRect();
                menu.classList.remove('hidden');
                const menuRect = menu.getBoundingClientRect();
                const top = (rect.bottom + menuRect.height + 8 > window.innerHeight)
                    ? rect.top - menuRect.height - 4
                    : rect.bottom + 4;
                menu.style.top = Math.max(8, top) + 'px';
                menu.style.left = Math.max(8, rect.right - menuRect.width) + 'px';
            }
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.action-menu')) {
                document.querySelectorAll('.action-menu').forEach(el => el.classList.add('hidden'));
            }
        });

        window.addEventListener('scroll', () => {
            document.querySelectorAll('.action-menu').forEach(el => el.classList.add('hidden'));
        }, true);
    </script>
    @endpush
@endif
@endsection
