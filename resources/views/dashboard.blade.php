@extends('layouts.app')

@section('title', 'Dashboard — PT Gopala Kana Rasa')

@section('content')
@if($user->isDivision())
    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Dashboard {{ $user->division?->name }}</h1>
            </div>
            <a href="{{ route('division-work.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold shadow-sm transition">
                Buka Pekerjaan Divisi →
            </a>
        </div>

        <!-- AdminLTE Small-Box Widgets -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="relative overflow-hidden rounded-md bg-slate-700 text-white shadow-sm">
                <div class="p-4">
                    <div class="text-3xl font-bold tabular-nums">{{ $kpis['menunggu'] }}</div>
                    <div class="text-xs text-slate-200 mt-1 font-medium">Menunggu Pengerjaan</div>
                </div>
                <a href="{{ route('division-work.index', ['group' => 'baru']) }}" class="block bg-black/15 hover:bg-black/25 px-4 py-1.5 text-xs font-medium text-center transition">
                    Lihat detail →
                </a>
            </div>
            <div class="relative overflow-hidden rounded-md bg-sky-600 text-white shadow-sm">
                <div class="p-4">
                    <div class="text-3xl font-bold tabular-nums">{{ $kpis['dikerjakan'] }}</div>
                    <div class="text-xs text-sky-100 mt-1 font-medium">Sedang Dikerjakan</div>
                </div>
                <a href="{{ route('division-work.index', ['group' => 'dikerjakan']) }}" class="block bg-black/15 hover:bg-black/25 px-4 py-1.5 text-xs font-medium text-center transition">
                    Lihat detail →
                </a>
            </div>
            <div class="relative overflow-hidden rounded-md bg-amber-500 text-white shadow-sm">
                <div class="p-4">
                    <div class="text-3xl font-bold tabular-nums">{{ $kpis['tertunda'] }}</div>
                    <div class="text-xs text-amber-50 mt-1 font-medium">Tertunda / Bahan Baku</div>
                </div>
                <a href="{{ route('division-work.index', ['group' => 'tertunda']) }}" class="block bg-black/15 hover:bg-black/25 px-4 py-1.5 text-xs font-medium text-center transition">
                    Lihat detail →
                </a>
            </div>
            <div class="relative overflow-hidden rounded-md bg-emerald-700 text-white shadow-sm">
                <div class="p-4">
                    <div class="text-3xl font-bold tabular-nums">{{ $kpis['selesai'] }}</div>
                    <div class="text-xs text-emerald-100 mt-1 font-medium">Item Selesai</div>
                </div>
                <a href="{{ route('division-work.index', ['group' => 'selesai']) }}" class="block bg-black/15 hover:bg-black/25 px-4 py-1.5 text-xs font-medium text-center transition">
                    Lihat detail →
                </a>
            </div>
            <div class="relative overflow-hidden rounded-md bg-rose-600 text-white shadow-sm">
                <div class="p-4">
                    <div class="text-3xl font-bold tabular-nums">{{ $kpis['overdue'] }}</div>
                    <div class="text-xs text-rose-100 mt-1 font-medium">Melewati Target</div>
                </div>
                <a href="{{ route('division-work.index') }}" class="block bg-black/15 hover:bg-black/25 px-4 py-1.5 text-xs font-medium text-center transition">
                    Periksa antrean →
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 bg-white rounded-md border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="font-semibold text-sm text-slate-800">Item Aktif Prioritas Divisi Anda</h2>
                    <a href="{{ route('division-work.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Kelola Semua →</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($upcomingItems as $item)
                        <a href="{{ route('division-work.show', $item) }}" class="block p-4 hover:bg-slate-50 transition">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <div class="text-xs text-slate-500">
                                        <span class="font-bold text-emerald-800 tabular-nums">{{ $item->order->order_number }}</span> •
                                        {{ $item->order->customer->company_brand ?? $item->order->customer->name }}
                                    </div>
                                    <p class="font-semibold text-sm text-slate-900 mt-0.5">{{ $item->item_name }} ({{ $item->quantity }} {{ $item->unit }})</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Target: {{ ($item->target_date ?? $item->order->target_date)?->format('d M Y') ?? '-' }}</p>
                                </div>
                                <span class="self-start sm:self-center inline-flex px-2.5 py-0.5 rounded text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200">{{ $item->status->name }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="p-8 text-center text-sm text-slate-500">Tidak ada item aktif saat ini.</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-md border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="font-semibold text-sm text-slate-800">Aktivitas Terbaru</h2>
                    <a href="{{ route('activity-logs.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Semua Log →</a>
                </div>
                <div class="divide-y divide-slate-100 max-h-[420px] overflow-y-auto">
                    @forelse($recentLogs as $log)
                        <div class="p-4 text-xs">
                            <div class="flex justify-between text-slate-400">
                                <span class="font-bold text-emerald-800">{{ $log->order->order_number }}</span>
                                <span>{{ $log->created_at?->format('d M H:i') }}</span>
                            </div>
                            <p class="font-medium text-slate-800 mt-0.5">{{ $log->orderItem->item_name }}</p>
                            <p class="text-slate-600 mt-0.5">{{ $log->fromStatus?->name ?? 'Baru' }} → <strong>{{ $log->toStatus->name }}</strong></p>
                            @if($log->note)<p class="text-slate-500 italic mt-1">"{{ $log->note }}"</p>@endif
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-500">Belum ada aktivitas.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@else
    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Dashboard</h1>
            @if($user->isAdmin())
                <a href="{{ route('orders.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                    </svg>
                    <span>Tambah Order</span>
                </a>
            @endif
        </div>

        <!-- AdminLTE v4 Small-Box Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="relative overflow-hidden rounded-md bg-emerald-800 text-white shadow-sm">
                <div class="p-4 flex items-center justify-between">
                    <div>
                        <div class="text-3xl font-bold tabular-nums">{{ $kpis['total_orders'] }}</div>
                        <div class="text-xs text-emerald-100 mt-1 font-medium">Total Order Masuk</div>
                    </div>
                    <svg class="w-12 h-12 text-white/20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <a href="{{ route('monitoring.index') }}" class="block bg-black/15 hover:bg-black/25 px-4 py-1.5 text-xs font-medium text-center transition">
                    Lihat semua order →
                </a>
            </div>

            <div class="relative overflow-hidden rounded-md bg-sky-600 text-white shadow-sm">
                <div class="p-4 flex items-center justify-between">
                    <div>
                        <div class="text-3xl font-bold tabular-nums">{{ $kpis['in_progress'] }}</div>
                        <div class="text-xs text-sky-100 mt-1 font-medium">Order Dalam Proses</div>
                    </div>
                    <svg class="w-12 h-12 text-white/20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <a href="{{ route('monitoring.index', ['overall_status' => 'dalam_proses']) }}" class="block bg-black/15 hover:bg-black/25 px-4 py-1.5 text-xs font-medium text-center transition">
                    Pantau progres →
                </a>
            </div>

            <div class="relative overflow-hidden rounded-md bg-amber-500 text-white shadow-sm">
                <div class="p-4 flex items-center justify-between">
                    <div>
                        <div class="text-3xl font-bold tabular-nums">{{ $kpis['waiting_material'] }}</div>
                        <div class="text-xs text-amber-50 mt-1 font-medium">Menunggu Bahan Baku</div>
                    </div>
                    <svg class="w-12 h-12 text-white/20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <a href="{{ route('division-work.index', ['group' => 'tertunda']) }}" class="block bg-black/15 hover:bg-black/25 px-4 py-1.5 text-xs font-medium text-center transition">
                    Lihat item tertunda →
                </a>
            </div>

            <div class="relative overflow-hidden rounded-md bg-rose-600 text-white shadow-sm">
                <div class="p-4 flex items-center justify-between">
                    <div>
                        <div class="text-3xl font-bold tabular-nums">{{ $kpis['overdue'] }}</div>
                        <div class="text-xs text-rose-100 mt-1 font-medium">Order Melewati Target</div>
                    </div>
                    <svg class="w-12 h-12 text-white/20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <a href="{{ route('monitoring.index', ['overall_status' => 'dalam_proses']) }}" class="block bg-black/15 hover:bg-black/25 px-4 py-1.5 text-xs font-medium text-center transition">
                    Tindak lanjuti →
                </a>
            </div>
        </div>

        <!-- Secondary Info-Boxes -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-md border border-slate-200 p-4 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Order Selesai</div>
                    <div class="text-xl font-bold text-slate-900 tabular-nums">{{ $kpis['completed'] }}</div>
                </div>
            </div>

            <div class="bg-white rounded-md border border-slate-200 p-4 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded bg-teal-100 text-teal-800 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Total Pelanggan</div>
                    <div class="text-xl font-bold text-slate-900 tabular-nums">{{ $kpis['total_customers'] }}</div>
                </div>
            </div>

            <div class="bg-white rounded-md border border-slate-200 p-4 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-xs text-slate-500">Total Tagihan Aktif</div>
                    <div class="text-sm font-bold text-slate-900 tabular-nums truncate">{{ \App\Services\CrmService::formatRupiah($kpis['total_invoiced']) }}</div>
                </div>
            </div>

            <div class="bg-white rounded-md border border-slate-200 p-4 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-xs text-slate-500">Sudah Dibayar ({{ $kpis['unpaid_invoices'] }} belum lunas)</div>
                    <div class="text-sm font-bold text-emerald-800 tabular-nums truncate">{{ \App\Services\CrmService::formatRupiah($kpis['total_paid']) }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-md border border-slate-200 shadow-sm">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-semibold text-sm text-slate-800">Beban Kerja per Divisi</h2>
                <a href="{{ route('division-work.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Pantau Antrean →</a>
            </div>
            <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach($divisionSummary as $div)
                    <div class="p-3.5 rounded border border-slate-200 bg-slate-50/60">
                        <div class="font-semibold text-sm text-slate-800">{{ $div['name'] }}</div>
                        <div class="mt-2 flex items-center justify-between text-xs">
                            <span class="text-slate-500">Aktif: <strong class="text-sky-700">{{ $div['active'] }}</strong></span>
                            <span class="text-slate-500">Selesai: <strong class="text-emerald-700">{{ $div['done'] }}</strong></span>
                            <span class="text-slate-500">Bahan: <strong class="text-amber-700">{{ $div['waiting_material'] }}</strong></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Orders & Activity Feed -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 bg-white rounded-md border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="font-semibold text-sm text-slate-800">Order Terbaru</h2>
                    <a href="{{ route('monitoring.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Lihat Semua →</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($recentOrders as $ord)
                        <a href="{{ route('orders.show', $ord) }}" class="block p-4 hover:bg-slate-50 transition">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-emerald-800 tabular-nums">{{ $ord->order_number }}</span>
                                    <span class="text-[11px] px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-medium">{{ $ord->category->name }}</span>
                                </div>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded {{ $ord->overall_status === 'selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($ord->overall_status === 'dibatalkan' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-sky-50 text-sky-700 border border-sky-200') }}">
                                    {{ $ord->overallStatusLabel() }}
                                </span>
                            </div>
                            <p class="font-semibold text-sm text-slate-900 mt-1">{{ $ord->title }}</p>
                            <div class="flex justify-between text-xs text-slate-500 mt-1">
                                <span>{{ $ord->customer->name }}{{ $ord->customer->company_brand ? ' — ' . $ord->customer->company_brand : '' }}</span>
                                <span>Target: {{ $ord->target_date?->format('d M Y') ?? '-' }}</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1.5 bg-slate-50 rounded px-2.5 py-1 border border-slate-100">{{ $ord->progressSummary() }}</p>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-md border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="font-semibold text-sm text-slate-800">Aktivitas Terbaru</h2>
                    <a href="{{ route('activity-logs.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Semua Log →</a>
                </div>
                <div class="divide-y divide-slate-100 max-h-[460px] overflow-y-auto">
                    @foreach($recentLogs as $log)
                        <div class="p-4 text-xs">
                            <div class="flex justify-between text-slate-400">
                                <span class="font-bold text-emerald-800">{{ $log->order->order_number }}</span>
                                <span>{{ $log->created_at?->format('d M H:i') }}</span>
                            </div>
                            <p class="font-medium text-slate-800 mt-0.5">{{ $log->orderItem->item_name }}</p>
                            <p class="text-slate-600 mt-0.5">{{ $log->fromStatus?->name ?? 'Baru' }} → <strong>{{ $log->toStatus->name }}</strong></p>
                            @if($log->note)<p class="text-slate-500 italic mt-1">"{{ $log->note }}"</p>@endif
                            <p class="text-[11px] text-slate-400 mt-1">Oleh {{ $log->changedByUser->full_name }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
