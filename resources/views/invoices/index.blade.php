@extends('layouts.app')

@section('title', 'Invoice — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Invoice</h1>
        @if(auth()->user()->isAdmin() && $uninvoicedOrders->isNotEmpty())
            <form method="GET" action="{{ route('invoices.create') }}" id="buat-invoice-form" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                <div class="relative w-full sm:w-80" id="invoice-order-combobox">
                    <input type="hidden" name="order_id" id="invoice-order-id">
                    <div class="relative">
                        <input type="text"
                               id="invoice-order-search"
                               autocomplete="off"
                               placeholder="Cari no. order atau nama pelanggan..."
                               class="w-full rounded border border-slate-300 bg-white pl-3 pr-8 py-2 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">
                        <svg class="w-4 h-4 text-slate-400 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                    <div id="invoice-order-dropdown"
                         class="hidden absolute left-0 right-0 mt-1 max-h-60 overflow-y-auto rounded border border-slate-200 bg-white shadow-lg z-40 divide-y divide-slate-100 text-xs">
                        @foreach($uninvoicedOrders as $uo)
                            @php $label = $uo->order_number . ' — ' . $uo->customer->name . ' (' . $uo->items->count() . ' item)'; @endphp
                            <button type="button"
                                    data-order-option
                                    data-id="{{ $uo->id }}"
                                    data-label="{{ $label }}"
                                    data-search="{{ strtolower($uo->order_number . ' ' . $uo->customer->name . ' ' . $uo->title) }}"
                                    class="w-full text-left px-3 py-2 hover:bg-emerald-50 text-slate-700 transition">
                                <div class="font-semibold text-slate-900">{{ $uo->order_number }} — {{ $uo->customer->name }}</div>
                                <div class="text-[11px] text-slate-500 truncate">{{ $uo->title }} ({{ $uo->items->count() }} item)</div>
                            </button>
                        @endforeach
                        <div id="invoice-order-empty" class="hidden px-3 py-3 text-center text-slate-400">
                            Order tidak ditemukan.
                        </div>
                    </div>
                </div>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold shadow-sm transition whitespace-nowrap">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                    </svg>
                    <span>Buat Invoice</span>
                </button>
            </form>
        @endif
    </div>

    <!-- SB Admin Style Card -->
    <div class="bg-white rounded-md border border-slate-200 shadow-sm">
        <div class="p-3 sm:p-4 space-y-4">
            <!-- Status Group Tabs -->
            <div class="flex flex-wrap items-center gap-1.5 pb-3 border-b border-slate-200">
                <span class="text-sm font-medium text-slate-600 mr-1">Filter status:</span>
                @php
                    $statusTabs = [
                        '' => 'Semua',
                        'draft' => 'Draft',
                        'sent' => 'Sent',
                        'partially_paid' => 'Partially Paid',
                        'paid' => 'Paid',
                        'overdue' => 'Overdue',
                        'cancelled' => 'Cancelled',
                    ];
                @endphp
                @foreach($statusTabs as $k => $v)
                    <a href="{{ route('invoices.index', array_filter(['payment_status' => $k, 'q' => $q, 'per_page' => $perPage])) }}"
                       class="px-3 py-1.5 rounded text-xs font-semibold transition {{ $paymentStatus === $k ? 'bg-emerald-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $v }}
                    </a>
                @endforeach
            </div>

            <!-- Toolbar -->
            <form method="GET" action="{{ route('invoices.index') }}"
                  class="flex flex-col md:flex-row md:items-center justify-between gap-3 text-sm text-slate-600">
                <input type="hidden" name="payment_status" value="{{ $paymentStatus }}">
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
                           placeholder="No. invoice, no. order, atau pelanggan..."
                           class="flex-1 min-w-0 md:w-80 rounded border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:border-emerald-700 focus:outline-none">
                    @if($q !== '')
                        <a href="{{ route('invoices.index', array_filter(['payment_status' => $paymentStatus, 'per_page' => $perPage])) }}"
                           class="shrink-0 px-3 py-1.5 rounded border border-slate-300 text-sm text-slate-600 hover:bg-slate-100 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <!-- Bordered Table -->
            <div class="overflow-x-auto border border-slate-200 rounded">
                <table class="w-full text-sm text-left border-separate border-spacing-0">
                    <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-600">
                        <tr>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 w-12 text-center whitespace-nowrap border-b-2 border-r border-slate-200">No</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">No. Invoice</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[200px] border-b-2 border-r border-slate-200">Order &amp; Pelanggan</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-right whitespace-nowrap border-b-2 border-r border-slate-200">Total Tagihan</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-right whitespace-nowrap border-b-2 border-r border-slate-200">Dibayar</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Status Bayar</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 w-16 text-center whitespace-nowrap border-b-2 border-slate-200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $index => $inv)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-emerald-50/30">
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-center text-slate-500 tabular-nums whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $invoices->firstItem() + $index }}</td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <div class="font-bold text-emerald-800 tabular-nums">{{ $inv->invoice_number }}</div>
                                    <div class="text-xs text-slate-500">v{{ $inv->version }} • {{ $inv->invoice_date?->format('d M Y') }}</div>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <div class="font-semibold text-slate-900">{{ $inv->order->customer->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $inv->order->order_number }} — {{ $inv->order->title }}</div>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-right font-bold tabular-nums whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ \App\Services\CrmService::formatRupiah($inv->total_amount) }}</td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-right font-semibold text-emerald-700 tabular-nums whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ \App\Services\CrmService::formatRupiah($inv->paid_amount) }}</td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <span class="inline-flex px-2.5 py-0.5 rounded text-xs font-semibold {{ $inv->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($inv->payment_status === 'partially_paid' ? 'bg-amber-50 text-amber-800 border border-amber-200' : ($inv->payment_status === 'overdue' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-slate-100 text-slate-700 border border-slate-200')) }}">
                                        {{ $inv->paymentStatusLabel() }}
                                    </span>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-center whitespace-nowrap border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <button type="button"
                                            onclick="toggleActionMenu('action-menu-{{ $inv->id }}', this, event)"
                                            class="p-1.5 rounded text-slate-500 hover:bg-slate-200/70 hover:text-slate-800 transition"
                                            aria-label="Aksi">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                        </svg>
                                    </button>

                                    <div id="action-menu-{{ $inv->id }}"
                                         class="action-dropdown hidden fixed w-44 rounded bg-white shadow-lg border border-slate-200 py-1 z-50 text-left">
                                        <a href="{{ route('invoices.show', $inv) }}"
                                           class="flex items-center gap-2 px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                            <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            <span>Detail</span>
                                        </a>
                                        <a href="{{ route('invoices.show', ['invoice' => $inv, 'print' => 1]) }}"
                                           target="_blank"
                                           class="flex items-center gap-2 px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                            <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                            </svg>
                                            <span>Cetak (Print)</span>
                                        </a>
                                        <a href="{{ route('invoices.pdf', $inv) }}"
                                           class="flex items-center gap-2 px-3.5 py-2 text-xs font-medium text-sky-700 hover:bg-sky-50">
                                            <svg class="w-3.5 h-3.5 text-sky-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            <span>Download PDF</span>
                                        </a>
                                        @if(auth()->user()->isAdmin())
                                            @php
                                                $custSnap = $inv->customer_snapshot;
                                                $waMsg = $invTemplate ? \App\Services\CrmService::renderTemplate($invTemplate->body, [
                                                    'Nama Pelanggan' => $custSnap['name'] ?? $inv->order->customer->name,
                                                    'Nomor Invoice' => $inv->invoice_number,
                                                    'Nomor Order' => $inv->order->order_number,
                                                    'Nama Order' => $inv->order->title,
                                                    'Total Tagihan' => \App\Services\CrmService::formatRupiah($inv->total_amount),
                                                    'Status' => $inv->paymentStatusLabel(),
                                                ]) : '';
                                            @endphp
                                            <a href="{{ \App\Services\CrmService::buildWhatsAppUrl($custSnap['whatsapp_number'] ?? $inv->order->customer->whatsapp_number, $waMsg) }}"
                                               target="_blank"
                                               class="flex items-center gap-2 px-3.5 py-2 text-xs font-medium text-emerald-700 hover:bg-emerald-50">
                                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                                </svg>
                                                <span>Kirim via WhatsApp</span>
                                            </a>
                                            <a href="{{ route('invoices.edit', $inv) }}"
                                               class="flex items-center gap-2 px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                <span>Revisi Invoice</span>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada invoice yang diterbitkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pt-1">
                @if($invoices->hasPages())
                    {{ $invoices->links('partials.pagination') }}
                @else
                    <div class="text-sm text-slate-500 text-center sm:text-left">
                        Menampilkan <span class="font-semibold text-slate-700">{{ $invoices->firstItem() ?? 0 }}</span>–<span class="font-semibold text-slate-700">{{ $invoices->lastItem() ?? 0 }}</span>
                        dari <span class="font-semibold text-slate-700">{{ $invoices->total() }}</span> data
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
            const menuWidth = menu.offsetWidth || 160;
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

    (function () {
        const combobox = document.getElementById('invoice-order-combobox');
        if (!combobox) return;

        const form = document.getElementById('buat-invoice-form');
        const hiddenInput = document.getElementById('invoice-order-id');
        const searchInput = document.getElementById('invoice-order-search');
        const dropdown = document.getElementById('invoice-order-dropdown');
        const emptyState = document.getElementById('invoice-order-empty');
        const options = Array.from(dropdown.querySelectorAll('[data-order-option]'));

        function filterOptions() {
            const term = searchInput.value.trim().toLowerCase();
            let visible = 0;
            options.forEach(opt => {
                const match = term === '' || opt.dataset.search.includes(term);
                opt.classList.toggle('hidden', !match);
                if (match) visible++;
            });
            emptyState.classList.toggle('hidden', visible > 0);
        }

        searchInput.addEventListener('focus', () => {
            filterOptions();
            dropdown.classList.remove('hidden');
        });

        searchInput.addEventListener('input', () => {
            hiddenInput.value = '';
            filterOptions();
            dropdown.classList.remove('hidden');
        });

        options.forEach(opt => {
            opt.addEventListener('click', () => {
                hiddenInput.value = opt.dataset.id;
                searchInput.value = opt.dataset.label;
                searchInput.classList.remove('border-rose-500');
                dropdown.classList.add('hidden');
            });
        });

        document.addEventListener('click', (e) => {
            if (!combobox.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

        form.addEventListener('submit', (e) => {
            if (!hiddenInput.value) {
                e.preventDefault();
                searchInput.classList.add('border-rose-500');
                searchInput.focus();
                filterOptions();
                dropdown.classList.remove('hidden');
            }
        });
    })();
</script>
@endpush
@endsection
