@extends('layouts.app')

@section('title', 'Monitoring Order — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Monitoring Order</h1>
    </div>

    <!-- SB Admin Style Card -->
    <div class="bg-white rounded-md border border-slate-200 shadow-sm">
        <div class="p-3 sm:p-4 space-y-4">
            <!-- Filters & Search Toolbar -->
            <form method="GET" action="{{ route('monitoring.index') }}" class="space-y-3 text-sm text-slate-600">
                <div class="flex flex-col lg:flex-row lg:items-center gap-2.5 pb-3 border-b border-slate-200">
                    <span class="text-sm font-medium text-slate-600 shrink-0">Filter:</span>
                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
                        <select name="category_id" onchange="this.form.submit()"
                                class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>

                        <select name="division_id" onchange="this.form.submit()"
                                class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">
                            <option value="">Semua Divisi</option>
                            @foreach($divisions as $div)
                                <option value="{{ $div->id }}" {{ (string) $divisionId === (string) $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                            @endforeach
                        </select>

                        <select name="overall_status" onchange="this.form.submit()"
                                class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">
                            <option value="">Semua Status</option>
                            <option value="dalam_proses" {{ $overallStatus === 'dalam_proses' ? 'selected' : '' }}>Dalam Proses</option>
                            <option value="selesai" {{ $overallStatus === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ $overallStatus === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>

                        <input type="date" name="date_from" value="{{ $dateFrom }}" onchange="this.form.submit()" title="Dari Tanggal Order"
                               class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">

                        <input type="date" name="date_to" value="{{ $dateTo }}" onchange="this.form.submit()" title="Sampai Tanggal Order"
                               class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">
                    </div>
                </div>

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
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
                               placeholder="No. order, judul, atau pelanggan..."
                               class="flex-1 min-w-0 md:w-80 rounded border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:border-emerald-700 focus:outline-none">
                        @if($q !== '' || $categoryId || $divisionId || $overallStatus || $dateFrom || $dateTo)
                            <a href="{{ route('monitoring.index', ['per_page' => $perPage]) }}"
                               class="shrink-0 px-3 py-1.5 rounded border border-slate-300 text-sm text-slate-600 hover:bg-slate-100 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <!-- SB Admin Bordered Table -->
            <div class="overflow-x-auto border border-slate-200 rounded">
                <table class="w-full text-sm text-left border-separate border-spacing-0">
                    <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-600">
                        <tr>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 w-12 text-center whitespace-nowrap border-b-2 border-r border-slate-200">No</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">No. Order / Tanggal</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[160px] border-b-2 border-r border-slate-200">Pelanggan</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[260px] border-b-2 border-r border-slate-200">Judul &amp; Progres Item</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Target</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Status</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 w-16 text-center whitespace-nowrap border-b-2 border-slate-200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $index => $ord)
                            @php
                                $slaDays = (int) \App\Models\SystemSetting::getValue('sla_reminder_days', '2');
                                $today = now()->startOfDay();
                                $targetDay = $ord->target_date?->copy()->startOfDay();
                                $diffDays = $targetDay ? (int) $today->diffInDays($targetDay, false) : null;
                                $isOverdue = $ord->overall_status === 'dalam_proses' && $diffDays !== null && $diffDays < 0;
                                $isApproaching = $ord->overall_status === 'dalam_proses' && $diffDays !== null && $diffDays >= 0 && $diffDays <= $slaDays;
                            @endphp
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-emerald-50/30">
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-center text-slate-500 tabular-nums whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $orders->firstItem() + $index }}</td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <div class="font-bold text-emerald-800 tabular-nums">{{ $ord->order_number }}</div>
                                    <div class="text-xs text-slate-500">{{ $ord->order_date?->format('d M Y') }}</div>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <div class="font-semibold text-slate-900">{{ $ord->customer->name }}</div>
                                    @if($ord->customer->company_brand)
                                        <div class="text-xs text-slate-500">{{ $ord->customer->company_brand }}</div>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <div class="font-semibold text-slate-900">{{ $ord->title }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $ord->progressSummary() }}</div>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <div class="{{ $isOverdue ? 'text-rose-600 font-semibold' : 'text-slate-600' }}">
                                        {{ $ord->target_date?->format('d M Y') ?? '-' }}
                                    </div>
                                    @if($isOverdue)
                                        <span class="inline-flex mt-0.5 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            Terlambat {{ abs($diffDays) }} hari
                                        </span>
                                    @elseif($isApproaching)
                                        <span class="inline-flex mt-0.5 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                            {{ $diffDays === 0 ? 'Jatuh Tempo Hari Ini' : 'H-' . $diffDays }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <span class="inline-flex px-2.5 py-0.5 rounded text-xs font-semibold {{ $ord->overall_status === 'selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($ord->overall_status === 'dibatalkan' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-sky-50 text-sky-700 border border-sky-200') }}">
                                        {{ $ord->overallStatusLabel() }}
                                    </span>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-center whitespace-nowrap border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <button type="button"
                                            onclick="toggleActionMenu('action-menu-{{ $ord->id }}', this, event)"
                                            class="p-1.5 rounded text-slate-500 hover:bg-slate-200/70 hover:text-slate-800 transition"
                                            aria-label="Aksi">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                        </svg>
                                    </button>

                                    <div id="action-menu-{{ $ord->id }}"
                                         class="action-dropdown hidden fixed w-36 rounded bg-white shadow-lg border border-slate-200 py-1 z-50 text-left">
                                        <a href="{{ route('orders.show', $ord) }}"
                                           class="flex items-center gap-2 px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                            <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            <span>Detail</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-500">Tidak ada order yang sesuai dengan filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Bottom Summary & Pagination -->
            <div class="pt-1">
                @if($orders->hasPages())
                    {{ $orders->links('partials.pagination') }}
                @else
                    <div class="text-sm text-slate-500 text-center sm:text-left">
                        Menampilkan <span class="font-semibold text-slate-700">{{ $orders->firstItem() ?? 0 }}</span>–<span class="font-semibold text-slate-700">{{ $orders->lastItem() ?? 0 }}</span>
                        dari <span class="font-semibold text-slate-700">{{ $orders->total() }}</span> data
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleActionMenu(id, btn, event) {
        event.stopPropagation();
        const menu = document.getElementById(id);
        const isHidden = menu.classList.contains('hidden');

        document.querySelectorAll('.action-dropdown').forEach(el => el.classList.add('hidden'));

        if (isHidden) {
            menu.classList.remove('hidden');
            const rect = btn.getBoundingClientRect();
            const menuWidth = menu.offsetWidth || 144;
            const menuHeight = menu.offsetHeight || 48;

            let left = rect.right - menuWidth;
            if (left < 8) left = 8;

            let top = rect.bottom + 4;
            if (top + menuHeight > window.innerHeight - 8) {
                top = rect.top - menuHeight - 4;
            }

            menu.style.left = left + 'px';
            menu.style.top = top + 'px';
        }
    }

    document.addEventListener('click', function () {
        document.querySelectorAll('.action-dropdown').forEach(el => el.classList.add('hidden'));
    });

    window.addEventListener('scroll', function () {
        document.querySelectorAll('.action-dropdown').forEach(el => el.classList.add('hidden'));
    }, true);
</script>
@endpush
@endsection
