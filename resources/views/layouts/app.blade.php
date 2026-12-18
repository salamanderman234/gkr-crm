<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PT Gopala Kana Rasa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Source Sans 3', sans-serif;
            background-color: #f4f6f9;
        }
        .tabular-nums { font-variant-numeric: tabular-nums; }

        /* AdminLTE v4 Sidebar Collapse on Desktop */
        @media (min-width: 1024px) {
            body.sidebar-collapse #sidebar {
                width: 4.5rem;
            }
            body.sidebar-collapse #main-wrapper {
                padding-left: 4.5rem;
            }
            body.sidebar-collapse #sidebar .sidebar-text,
            body.sidebar-collapse #sidebar .sidebar-header,
            body.sidebar-collapse #sidebar .sidebar-badge,
            body.sidebar-collapse #sidebar .sidebar-user-info {
                display: none;
            }
            body.sidebar-collapse #sidebar .nav-link-item {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }
            body.sidebar-collapse #sidebar .brand-link {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }
        }

        .sidebar-scroll::-webkit-scrollbar { width: 5px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(167, 243, 208, 0.2); border-radius: 9999px; }

        @media print {
            .no-print { display: none !important; }
            #main-wrapper { padding-left: 0 !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="text-slate-800 antialiased">
@php
    $authUser = auth()->user();
    $headerNotifications = $authUser
        ? \App\Models\AppNotification::where('recipient_user_id', $authUser->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(15)
            ->get()
        : collect();
    $unreadCount = $authUser
        ? \App\Models\AppNotification::where('recipient_user_id', $authUser->id)->where('is_read', false)->count()
        : 0;

    $initials = collect(explode(' ', $authUser->full_name ?? 'U'))
        ->filter()
        ->take(2)
        ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
        ->implode('');

    $breadcrumbs = match (true) {
        request()->routeIs('dashboard') => [
            ['label' => 'Dashboard', 'url' => null],
        ],
        request()->routeIs('customers.create') => [
            ['label' => 'Data Pelanggan', 'url' => route('customers.index')],
            ['label' => 'Tambah', 'url' => null],
        ],
        request()->routeIs('customers.edit') => [
            ['label' => 'Data Pelanggan', 'url' => route('customers.index')],
            ['label' => 'Edit', 'url' => null],
        ],
        request()->routeIs('customers.show') => [
            ['label' => 'Data Pelanggan', 'url' => route('customers.index')],
            ['label' => 'Detail', 'url' => null],
        ],
        request()->routeIs('customers.*') => [
            ['label' => 'Data Pelanggan', 'url' => null],
        ],
        request()->routeIs('orders.create') => [
            ['label' => 'Order Masuk', 'url' => route('orders.index')],
            ['label' => 'Tambah', 'url' => null],
        ],
        request()->routeIs('orders.edit') => [
            ['label' => 'Order Masuk', 'url' => route('orders.index')],
            ['label' => 'Edit', 'url' => null],
        ],
        request()->routeIs('orders.show') => [
            ['label' => 'Monitoring Order', 'url' => route('monitoring.index')],
            ['label' => 'Detail', 'url' => null],
        ],
        request()->routeIs('orders.*') => [
            ['label' => 'Order Masuk', 'url' => null],
        ],
        request()->routeIs('monitoring.*') => [
            ['label' => 'Monitoring Order', 'url' => null],
        ],
        request()->routeIs('division-work.show') => [
            ['label' => 'Pekerjaan Divisi', 'url' => route('division-work.index')],
            ['label' => 'Detail', 'url' => null],
        ],
        request()->routeIs('division-work.edit') => [
            ['label' => 'Pekerjaan Divisi', 'url' => route('division-work.index')],
            ['label' => 'Update Status', 'url' => null],
        ],
        request()->routeIs('division-work.*') => [
            ['label' => 'Pekerjaan Divisi', 'url' => null],
        ],
        request()->routeIs('activity-logs.*') => [
            ['label' => 'Riwayat Aktivitas', 'url' => null],
        ],
        request()->routeIs('reports.*') => [
            ['label' => 'Laporan', 'url' => null],
        ],
        request()->routeIs('invoices.create') => [
            ['label' => 'Invoice', 'url' => route('invoices.index')],
            ['label' => 'Buat Invoice', 'url' => null],
        ],
        request()->routeIs('invoices.edit') => [
            ['label' => 'Invoice', 'url' => route('invoices.index')],
            ['label' => 'Revisi', 'url' => null],
        ],
        request()->routeIs('invoices.show') => [
            ['label' => 'Invoice', 'url' => route('invoices.index')],
            ['label' => 'Detail', 'url' => null],
        ],
        request()->routeIs('invoices.*') => [
            ['label' => 'Invoice', 'url' => null],
        ],
        request()->routeIs('notifications.*') => [
            ['label' => 'Notifikasi', 'url' => null],
        ],
        request()->routeIs('settings.users.create') => [
            ['label' => 'Pengaturan', 'url' => route('settings.index', ['tab' => 'users'])],
            ['label' => 'Tambah Pengguna', 'url' => null],
        ],
        request()->routeIs('settings.users.edit') => [
            ['label' => 'Pengaturan', 'url' => route('settings.index', ['tab' => 'users'])],
            ['label' => 'Edit Pengguna', 'url' => null],
        ],
        request()->routeIs('settings.*') => [
            ['label' => 'Pengaturan', 'url' => null],
        ],
        default => [
            ['label' => 'Halaman', 'url' => null],
        ],
    };
@endphp

<div class="min-h-screen flex">
    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-backdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 z-30 bg-slate-900/50 hidden lg:hidden no-print"></div>

    <!-- AdminLTE v4 Fixed Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 h-screen w-[250px] bg-emerald-950 text-emerald-100 flex flex-col overflow-hidden shadow-xl transition-all duration-200 transform -translate-x-full lg:translate-x-0 shrink-0 no-print">
        <!-- Brand Logo (Fixed Top) -->
        <div class="h-14 shrink-0 px-4 flex items-center justify-between border-b border-emerald-900/80">
            <a href="{{ route('dashboard') }}" class="brand-link flex-1 flex items-center gap-3 hover:opacity-90 transition min-w-0">
                <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white font-bold text-sm shadow shrink-0">
                    G
                </div>
                <div class="sidebar-text leading-tight overflow-hidden">
                    <div class="font-bold text-sm tracking-tight text-white truncate">Gopala Kana Rasa</div>
                </div>
            </a>
            <button onclick="toggleMobileSidebar()" class="lg:hidden p-1.5 rounded-lg text-emerald-300 hover:bg-emerald-900 hover:text-white transition" aria-label="Tutup Menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation (Only Scrollable Container) -->
        <nav class="flex-1 min-h-0 overflow-y-auto sidebar-scroll px-2.5 py-3 space-y-4 text-[13px]">
            <!-- UTAMA -->
            <div class="space-y-1">
                <div class="sidebar-header px-3 pt-1 pb-1 text-[10px] font-bold tracking-wider uppercase text-emerald-400/70">
                    UTAMA
                </div>
                @php $active = request()->routeIs('dashboard'); @endphp
                <a href="{{ route('dashboard') }}"
                   title="Dashboard"
                   class="nav-link-item flex items-center justify-between px-3 py-2 rounded-lg font-medium transition {{ $active ? 'bg-emerald-700 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-emerald-900/70 hover:text-white' }}">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $active ? 'text-white' : 'text-emerald-300/80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span class="sidebar-text truncate">Dashboard</span>
                    </span>
                </a>
            </div>

            @if(in_array($authUser->role?->code, ['admin', 'management']))
                <!-- CRM & ORDER -->
                <div class="space-y-1">
                    <div class="sidebar-header px-3 pt-1 pb-1 text-[10px] font-bold tracking-wider uppercase text-emerald-400/70">
                        CRM &amp; ORDER
                    </div>
                    @php $custActive = request()->routeIs('customers.*'); @endphp
                    <a href="{{ route('customers.index') }}"
                       title="Data Pelanggan"
                       class="nav-link-item flex items-center justify-between px-3 py-2 rounded-lg font-medium transition {{ $custActive ? 'bg-emerald-700 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-emerald-900/70 hover:text-white' }}">
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ $custActive ? 'text-white' : 'text-emerald-300/80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="sidebar-text truncate">Data Pelanggan</span>
                        </span>
                    </a>
                    @php $orderActive = request()->routeIs('orders.*') && !request()->routeIs('orders.show'); @endphp
                    <a href="{{ route('orders.index') }}"
                       title="Order Masuk"
                       class="nav-link-item flex items-center justify-between px-3 py-2 rounded-lg font-medium transition {{ $orderActive ? 'bg-emerald-700 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-emerald-900/70 hover:text-white' }}">
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ $orderActive ? 'text-white' : 'text-emerald-300/80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            <span class="sidebar-text truncate">Order Masuk</span>
                        </span>
                    </a>
                    @php $monActive = request()->routeIs('monitoring.*') || request()->routeIs('orders.show'); @endphp
                    <a href="{{ route('monitoring.index') }}"
                       title="Monitoring Order"
                       class="nav-link-item flex items-center justify-between px-3 py-2 rounded-lg font-medium transition {{ $monActive ? 'bg-emerald-700 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-emerald-900/70 hover:text-white' }}">
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ $monActive ? 'text-white' : 'text-emerald-300/80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <span class="sidebar-text truncate">Monitoring Order</span>
                        </span>
                    </a>
                </div>
            @endif

            <!-- PRODUKSI & AKTIVITAS -->
            <div class="space-y-1">
                <div class="sidebar-header px-3 pt-1 pb-1 text-[10px] font-bold tracking-wider uppercase text-emerald-400/70">
                    PRODUKSI &amp; AKTIVITAS
                </div>
                @php $divWorkActive = request()->routeIs('division-work.*'); @endphp
                <a href="{{ route('division-work.index') }}"
                   title="Pekerjaan Divisi"
                   class="nav-link-item flex items-center justify-between px-3 py-2 rounded-lg font-medium transition {{ $divWorkActive ? 'bg-emerald-700 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-emerald-900/70 hover:text-white' }}">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $divWorkActive ? 'text-white' : 'text-emerald-300/80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="sidebar-text truncate">Pekerjaan Divisi</span>
                    </span>
                </a>
                @php $logActive = request()->routeIs('activity-logs.*'); @endphp
                <a href="{{ route('activity-logs.index') }}"
                   title="Riwayat Aktivitas"
                   class="nav-link-item flex items-center justify-between px-3 py-2 rounded-lg font-medium transition {{ $logActive ? 'bg-emerald-700 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-emerald-900/70 hover:text-white' }}">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $logActive ? 'text-white' : 'text-emerald-300/80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="sidebar-text truncate">Riwayat Aktivitas</span>
                    </span>
                </a>
            </div>

            @if(in_array($authUser->role?->code, ['admin', 'management']))
                <!-- KEUANGAN & SISTEM -->
                <div class="space-y-1">
                    <div class="sidebar-header px-3 pt-1 pb-1 text-[10px] font-bold tracking-wider uppercase text-emerald-400/70">
                        KEUANGAN &amp; SISTEM
                    </div>
                    @php $invActive = request()->routeIs('invoices.*'); @endphp
                    <a href="{{ route('invoices.index') }}"
                       title="Invoice"
                       class="nav-link-item flex items-center justify-between px-3 py-2 rounded-lg font-medium transition {{ $invActive ? 'bg-emerald-700 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-emerald-900/70 hover:text-white' }}">
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ $invActive ? 'text-white' : 'text-emerald-300/80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span class="sidebar-text truncate">Invoice</span>
                        </span>
                    </a>
                    @php $repActive = request()->routeIs('reports.*'); @endphp
                    <a href="{{ route('reports.index') }}"
                       title="Laporan"
                       class="nav-link-item flex items-center justify-between px-3 py-2 rounded-lg font-medium transition {{ $repActive ? 'bg-emerald-700 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-emerald-900/70 hover:text-white' }}">
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ $repActive ? 'text-white' : 'text-emerald-300/80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span class="sidebar-text truncate">Laporan</span>
                        </span>
                    </a>
                    @php $setActive = request()->routeIs('settings.*'); @endphp
                    <a href="{{ route('settings.index') }}"
                       title="Pengaturan"
                       class="nav-link-item flex items-center justify-between px-3 py-2 rounded-lg font-medium transition {{ $setActive ? 'bg-emerald-700 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-emerald-900/70 hover:text-white' }}">
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ $setActive ? 'text-white' : 'text-emerald-300/80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="sidebar-text truncate">Pengaturan</span>
                        </span>
                    </a>
                </div>
            @endif
        </nav>

        <!-- Sidebar Footer User Badge (Fixed Bottom) -->
        <div class="p-3 shrink-0 border-t border-emerald-900/80 bg-emerald-950/80">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-emerald-700 text-white text-xs font-bold flex items-center justify-center shrink-0">
                    {{ $initials }}
                </div>
                <div class="sidebar-user-info min-w-0 flex-1 leading-tight">
                    <div class="text-xs font-semibold text-white truncate">{{ $authUser->full_name }}</div>
                    <div class="text-[11px] text-emerald-300/80 truncate">{{ $authUser->division?->name ?? $authUser->role?->name }}</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div id="main-wrapper" class="flex-1 flex flex-col min-w-0 min-h-screen overflow-x-hidden lg:pl-[250px] transition-all duration-200">
        <!-- AdminLTE v4 Top Navbar -->
        <header class="sticky top-0 z-20 h-14 bg-white border-b border-slate-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] px-3 lg:px-5 flex items-center justify-between no-print">
            <!-- Left Navbar Links -->
            <div class="flex items-center gap-2 sm:gap-4">
                <button onclick="toggleSidebar()" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition" title="Toggle Sidebar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <!-- Right Navbar Links -->
            <div class="flex items-center gap-1.5 sm:gap-2">
                <!-- Notification Bell Dropdown -->
                <div class="relative">
                    <button onclick="toggleDropdown('notif-dropdown')"
                            class="relative p-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition" title="Notifikasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span id="notif-bell-badge"
                              class="{{ $unreadCount > 0 ? 'flex' : 'hidden' }} absolute top-1 right-1 min-w-[16px] h-[16px] px-1 items-center justify-center rounded-full bg-amber-500 text-white text-[10px] font-bold leading-none">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    </button>

                    <div id="notif-dropdown" class="dropdown-menu hidden absolute right-0 mt-2 w-80 sm:w-96 rounded-lg bg-white shadow-xl border border-slate-200 overflow-hidden z-50">
                        <div class="flex items-center justify-between px-4 py-2.5 border-b border-slate-200 bg-slate-50">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-800">Notifikasi</span>
                                <span id="notif-unread-label" class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-semibold {{ $unreadCount > 0 ? '' : 'hidden' }}">
                                    {{ $unreadCount }} baru
                                </span>
                            </div>
                            <button id="notif-read-all-btn"
                                    type="button"
                                    onclick="markAllNotificationsRead(event)"
                                    class="{{ $unreadCount > 0 ? '' : 'hidden' }} inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-900 hover:underline transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Tandai semua dibaca</span>
                            </button>
                        </div>
                        <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                            @forelse($headerNotifications as $n)
                                <div data-notif-item="{{ $n->id }}"
                                     class="flex items-start gap-2.5 px-4 py-3 transition {{ !$n->is_read ? 'bg-emerald-50/40 hover:bg-emerald-50/70' : 'bg-white hover:bg-slate-50' }}">
                                    <span data-notif-dot class="mt-1.5 w-2 h-2 rounded-full shrink-0 {{ !$n->is_read ? 'bg-emerald-600' : 'bg-slate-200' }}"></span>
                                    <form method="POST" action="{{ route('notifications.read', $n) }}" class="flex-1 min-w-0">
                                        @csrf
                                        <button type="submit" class="w-full text-left block">
                                            <p data-notif-title class="text-xs {{ !$n->is_read ? 'font-bold text-slate-900' : 'font-medium text-slate-600' }}">{{ $n->title }}</p>
                                            <p class="text-xs text-slate-600 mt-0.5 line-clamp-2">{{ $n->message }}</p>
                                            <p class="text-[10px] text-slate-400 mt-1">{{ $n->created_at?->format('d M Y H:i') }}</p>
                                        </button>
                                    </form>
                                    @if(!$n->is_read)
                                        <button type="button"
                                                data-notif-read-btn
                                                onclick="markNotificationRead({{ $n->id }}, this, event)"
                                                title="Tandai sudah dibaca"
                                                class="shrink-0 mt-0.5 p-1 rounded text-emerald-700 hover:bg-emerald-100 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            @empty
                                <div class="p-6 text-center text-xs text-slate-500">Belum ada notifikasi.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- User Menu Dropdown -->
                <div class="relative">
                    <button onclick="toggleDropdown('user-dropdown')" class="flex items-center gap-2 pl-2 pr-2.5 py-1.5 rounded-lg hover:bg-slate-100 transition">
                        <span class="w-7 h-7 rounded-full bg-emerald-800 text-white text-xs font-bold flex items-center justify-center">
                            {{ $initials }}
                        </span>
                        <span class="hidden md:inline-block text-xs font-semibold text-slate-700 max-w-[140px] truncate">{{ $authUser->full_name }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div id="user-dropdown" class="dropdown-menu hidden absolute right-0 mt-2 w-60 rounded-lg bg-white shadow-lg border border-slate-200 py-1.5 z-50">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <div class="text-xs font-semibold text-slate-900 truncate">{{ $authUser->full_name }}</div>
                            <div class="text-[11px] text-slate-500 truncate">{{ $authUser->email }}</div>
                            <span class="inline-block mt-1.5 px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-semibold">
                                {{ $authUser->division?->name ?? $authUser->role?->name }}
                            </span>
                        </div>
                        <div class="pt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50 transition">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- AdminLTE v4 Content Header (Breadcrumb Bar) -->
        <div class="px-4 lg:px-6 pt-4 pb-1 flex flex-wrap items-center justify-between gap-2 no-print">
            <div class="text-xs font-medium text-slate-500 flex items-center gap-1.5">
                <a href="{{ route('dashboard') }}" class="text-emerald-700 hover:underline">Home</a>
                @foreach($breadcrumbs as $crumb)
                    <span>/</span>
                    @if($crumb['url'])
                        <a href="{{ $crumb['url'] }}" class="text-emerald-700 hover:underline">{{ $crumb['label'] }}</a>
                    @else
                        <span class="text-slate-700 font-semibold">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Main App Content -->
        <main class="flex-1 px-4 lg:px-6 py-4 max-w-[1600px] w-full mx-auto">
            @if(session('success'))
                <div class="mb-4 bg-emerald-50 border-l-4 border-emerald-600 border-y border-r border-emerald-200 px-4 py-3 text-xs font-medium text-emerald-900 shadow-sm no-print">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('info'))
                <div class="mb-4 bg-sky-50 border-l-4 border-sky-600 border-y border-r border-sky-200 px-4 py-3 text-xs font-medium text-sky-900 shadow-sm no-print">
                    {{ session('info') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 bg-rose-50 border-l-4 border-rose-600 border-y border-r border-rose-200 px-4 py-3 text-xs font-medium text-rose-800 shadow-sm no-print">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- AdminLTE v4 Footer -->
        <footer class="mt-auto bg-white border-t border-slate-200 px-4 lg:px-6 py-3 flex flex-col sm:flex-row items-center justify-between gap-1 text-center sm:text-left text-xs text-slate-500 no-print">
            <div>
                <strong>Copyright &copy; {{ date('Y') }} <span class="text-emerald-800">PT Gopala Kana Rasa</span>.</strong> All rights reserved.
            </div>
            <div class="text-slate-400">CRM &amp; Order Management v1.0</div>
        </footer>
    </div>
</div>

<script>
    function toggleSidebar() {
        if (window.innerWidth >= 1024) {
            document.body.classList.toggle('sidebar-collapse');
            try {
                localStorage.setItem('gkr_sidebar_collapsed', document.body.classList.contains('sidebar-collapse') ? '1' : '0');
            } catch (e) {}
        } else {
            toggleMobileSidebar();
        }
    }

    function toggleMobileSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }

    function toggleDropdown(id) {
        document.querySelectorAll('.dropdown-menu').forEach(el => {
            if (el.id !== id) el.classList.add('hidden');
        });
        document.getElementById(id).classList.toggle('hidden');
    }

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.relative')) {
            document.querySelectorAll('.dropdown-menu').forEach(el => el.classList.add('hidden'));
        }
    });

    function updateNotificationBadge(unreadCount) {
        const badge = document.getElementById('notif-bell-badge');
        const label = document.getElementById('notif-unread-label');
        const readAllBtn = document.getElementById('notif-read-all-btn');

        if (badge) {
            if (unreadCount > 0) {
                badge.textContent = unreadCount > 99 ? '99+' : String(unreadCount);
                badge.classList.remove('hidden');
                badge.classList.add('flex');
            } else {
                badge.classList.add('hidden');
                badge.classList.remove('flex');
            }
        }
        if (label) {
            if (unreadCount > 0) {
                label.textContent = unreadCount + ' baru';
                label.classList.remove('hidden');
            } else {
                label.classList.add('hidden');
            }
        }
        if (readAllBtn) {
            readAllBtn.classList.toggle('hidden', unreadCount <= 0);
        }
    }

    function markNotificationItemAsReadUI(item) {
        if (!item) return;
        item.classList.remove('bg-emerald-50/40', 'hover:bg-emerald-50/70');
        item.classList.add('bg-white', 'hover:bg-slate-50');
        const dot = item.querySelector('[data-notif-dot]');
        if (dot) {
            dot.classList.remove('bg-emerald-600');
            dot.classList.add('bg-slate-200');
        }
        const title = item.querySelector('[data-notif-title]');
        if (title) {
            title.classList.remove('font-bold', 'text-slate-900');
            title.classList.add('font-medium', 'text-slate-600');
        }
        const btn = item.querySelector('[data-notif-read-btn]');
        if (btn) btn.remove();
    }

    async function markNotificationRead(id, btn, event) {
        if (event) event.stopPropagation();
        try {
            const res = await fetch(`{{ url('/notifications') }}/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            });
            if (!res.ok) return;
            const data = await res.json();
            markNotificationItemAsReadUI(btn.closest('[data-notif-item]'));
            updateNotificationBadge(data.unread_count ?? 0);
        } catch (e) {}
    }

    async function markAllNotificationsRead(event) {
        if (event) event.stopPropagation();
        try {
            const res = await fetch(`{{ route('notifications.read-all') }}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            });
            if (!res.ok) return;
            document.querySelectorAll('#notif-dropdown [data-notif-item]').forEach(markNotificationItemAsReadUI);
            updateNotificationBadge(0);
        } catch (e) {}
    }

    function toggleFullscreen() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen?.();
        } else {
            document.exitFullscreen?.();
        }
    }

    try {
        if (window.innerWidth >= 1024 && localStorage.getItem('gkr_sidebar_collapsed') === '1') {
            document.body.classList.add('sidebar-collapse');
        }
    } catch (e) {}
</script>
@stack('scripts')
</body>
</html>
