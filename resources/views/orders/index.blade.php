@extends('layouts.app')

@section('title', 'Order Masuk — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Order Masuk</h1>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('orders.create') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold shadow-sm transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                </svg>
                <span>Tambah Order</span>
            </a>
        @endif
    </div>

    <!-- SB Admin Style Card -->
    <div class="bg-white rounded-md border border-slate-200 shadow-sm">
        <div class="p-3 sm:p-4 space-y-4">
            <!-- SB Admin DataTables Toolbar -->
            <form method="GET" action="{{ route('orders.index') }}"
                  class="flex flex-col md:flex-row md:items-center justify-between gap-3 text-sm text-slate-600">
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
                    @if($q !== '')
                        <a href="{{ route('orders.index', ['per_page' => $perPage]) }}"
                           class="shrink-0 px-3 py-1.5 rounded border border-slate-300 text-sm text-slate-600 hover:bg-slate-100 transition">
                            Reset
                        </a>
                    @endif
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
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[200px] border-b-2 border-r border-slate-200">Judul Order</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 w-20 text-center whitespace-nowrap border-b-2 border-r border-slate-200">Item</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Status</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 w-16 text-center whitespace-nowrap border-b-2 border-slate-200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $index => $ord)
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
                                    <div class="font-medium text-slate-800">{{ $ord->title }}</div>
                                    <div class="text-xs text-slate-500">{{ $ord->category->name }}</div>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-center font-semibold text-slate-700 tabular-nums whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $ord->items_count }}</td>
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
                                         class="action-dropdown hidden fixed w-40 rounded bg-white shadow-lg border border-slate-200 py-1 z-50 text-left">
                                        @if($ord->invoice)
                                            <a href="{{ route('invoices.show', $ord->invoice) }}"
                                               class="flex items-center gap-2 px-3.5 py-2 text-xs font-medium text-emerald-700 hover:bg-emerald-50">
                                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                                <span>Lihat Invoice</span>
                                            </a>
                                        @elseif(auth()->user()->isAdmin() && $ord->overall_status !== 'dibatalkan')
                                            <a href="{{ route('invoices.create', ['order_id' => $ord->id]) }}"
                                               class="flex items-center gap-2 px-3.5 py-2 text-xs font-medium text-emerald-700 hover:bg-emerald-50">
                                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                <span>Buat Invoice</span>
                                            </a>
                                        @endif
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('orders.edit', $ord) }}"
                                               class="flex items-center gap-2 px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                <span>Edit</span>
                                            </a>
                                            <form method="POST" action="{{ route('orders.destroy', $ord) }}"
                                                  onsubmit="return confirm('Hapus order {{ addslashes($ord->order_number) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="w-full flex items-center gap-2 text-left px-3.5 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50">
                                                    <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    <span>Delete</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada data order.</td>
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
            const menuHeight = menu.offsetHeight || 110;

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
