@extends('layouts.app')

@section('title', 'Detail Order — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Detail Order</h1>
        <div class="flex flex-wrap gap-2">
            @if(auth()->user()->isAdmin())
                <button type="button" onclick="openWaModal('order_completed')"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition">
                    Hubungi WhatsApp
                </button>
            @endif
            @if($order->invoice)
                <a href="{{ route('invoices.show', $order->invoice) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold shadow-sm transition">
                    Lihat Invoice ({{ $order->invoice->invoice_number }})
                </a>
            @elseif(auth()->user()->isAdmin() && $order->overall_status !== 'dibatalkan')
                <a href="{{ route('invoices.create', ['order_id' => $order->id]) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold shadow-sm transition">
                    + Buat Invoice
                </a>
            @endif
            <a href="{{ route('monitoring.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition shrink-0">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-6">
        <div class="space-y-6 text-sm">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Order</label>
                    <input type="text" value="{{ $order->order_number }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 font-semibold text-slate-700 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Order</label>
                    <input type="text" value="{{ $order->order_date?->format('d M Y') ?? '-' }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status Keseluruhan</label>
                    <input type="text" value="{{ $order->overallStatusLabel() }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pelanggan</label>
                    <input type="text" value="{{ $order->customer->name }}{{ $order->customer->company_brand ? ' — ' . $order->customer->company_brand : '' }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Order</label>
                    <input type="text" value="{{ $order->category->name }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Target Selesai</label>
                    <input type="text" value="{{ $order->target_date?->format('d M Y') ?? '-' }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama / Judul Order</label>
                <input type="text" value="{{ $order->title }}" disabled
                       class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Order</label>
                <textarea rows="2" disabled
                          class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">{{ $order->notes ?? '-' }}</textarea>
            </div>

            @if($order->attachments->isNotEmpty())
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Lampiran Order</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($order->attachments as $att)
                            <a href="{{ route('attachments.download', $att) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-slate-200 bg-slate-50 text-xs font-medium text-emerald-800 hover:bg-slate-100">
                                {{ $att->file_name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Daftar Item -->
            <div class="space-y-2">
                <label class="block text-xs font-semibold text-slate-700">Daftar Item / Sample ({{ $order->items->count() }})</label>
                <div class="overflow-x-auto border border-slate-200 rounded">
                    <table class="w-full text-sm text-left border-separate border-spacing-0">
                        <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-600">
                            <tr>
                                <th class="px-3 py-2.5 w-12 text-center border-b-2 border-r border-slate-200">No</th>
                                <th class="px-3 py-2.5 border-b-2 border-r border-slate-200">Nama Item / Sample</th>
                                <th class="px-3 py-2.5 text-center border-b-2 border-r border-slate-200">Qty</th>
                                <th class="px-3 py-2.5 border-b-2 border-r border-slate-200">Divisi</th>
                                <th class="px-3 py-2.5 border-b-2 border-r border-slate-200">Status</th>
                                <th class="px-3 py-2.5 w-16 text-center border-b-2 border-slate-200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $idx => $item)
                                <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-emerald-50/30">
                                    <td class="px-3 py-2.5 text-center text-slate-500 tabular-nums border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $idx + 1 }}</td>
                                    <td class="px-3 py-2.5 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                        <div class="font-semibold text-slate-900">{{ $item->item_name }}</div>
                                        @if($item->notes)
                                            <div class="text-xs text-slate-500">{{ $item->notes }}</div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2.5 text-center tabular-nums whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $item->quantity }} {{ $item->unit }}</td>
                                    <td class="px-3 py-2.5 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $item->division->name }}</td>
                                    <td class="px-3 py-2.5 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                        <span class="inline-flex px-2.5 py-0.5 rounded text-xs font-semibold {{ $item->status->is_terminal_done ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($item->status->is_terminal_cancelled ? 'bg-rose-50 text-rose-700 border border-rose-200' : (in_array($item->status->code, ['menunggu_bahan_baku', 'menunggu_approval']) ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-sky-50 text-sky-700 border border-sky-200')) }}">
                                            {{ $item->status->name }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2.5 text-center whitespace-nowrap border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                        <button type="button"
                                                onclick="toggleActionMenu('item-action-menu-{{ $item->id }}', this, event)"
                                                class="p-1.5 rounded text-slate-500 hover:bg-slate-200/70 hover:text-slate-800 transition"
                                                aria-label="Aksi">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                            </svg>
                                        </button>

                                        <div id="item-action-menu-{{ $item->id }}"
                                             class="action-dropdown hidden fixed w-48 rounded bg-white shadow-lg border border-slate-200 py-1 z-50 text-left">
                                            <a href="{{ route('division-work.show', $item) }}"
                                               class="flex items-center gap-2 px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                <span>Detail Pekerjaan</span>
                                            </a>
                                            @if(auth()->user()->isAdmin() && $item->status->is_terminal_done)
                                                <button type="button"
                                                        onclick="openWaModal('item_completed', '{{ addslashes($item->item_name) }}', '{{ addslashes($item->status->name) }}')"
                                                        class="w-full flex items-center gap-2 text-left px-3.5 py-2 text-xs font-medium text-emerald-700 hover:bg-emerald-50">
                                                    <span>WA Item Selesai</span>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if(auth()->user()->isAdmin())
                <div class="flex justify-end pt-3 border-t border-slate-100">
                    <a href="{{ route('orders.edit', $order) }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold shadow-sm transition">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span>Edit Order</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
<!-- Direct WhatsApp Modal -->
<div id="wa-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
    <div class="w-full max-w-lg rounded-md bg-white shadow-2xl border border-slate-200 overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 bg-emerald-800 text-white">
            <div>
                <h3 class="font-semibold text-base">Hubungi via WhatsApp</h3>
                <p class="text-xs text-emerald-100">{{ $order->customer->name }} ({{ $order->customer->whatsapp_number }})</p>
            </div>
            <button type="button" onclick="document.getElementById('wa-modal').classList.add('hidden')" class="text-emerald-200 hover:text-white">✕</button>
        </div>
        <div class="p-5 space-y-4 text-sm">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Template Pesan</label>
                <select id="wa-template-select" onchange="applyWaTemplate()" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    @foreach($templates as $tpl)
                        <option value="{{ $tpl->code }}">{{ $tpl->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pesan (Dapat Diedit Sebelum Dikirim)</label>
                <textarea id="wa-message-body" rows="5" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="launchWhatsApp()" class="px-4 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold">Buka WhatsApp</button>
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
    const waTemplates = @json($templates);
    const waVars = {
        'Nama Pelanggan': @json($order->customer->name),
        'Nomor Order': @json($order->order_number),
        'Nama Order': @json($order->title),
        'Status': @json($order->overallStatusLabel()),
        'Nomor Invoice': @json($order->invoice?->invoice_number ?? '-'),
        'Total Tagihan': @json($order->invoice ? \App\Services\CrmService::formatRupiah($order->invoice->total_amount) : '-'),
        'Nama Item': '',
    };

    function openWaModal(defaultCode, itemName = '', itemStatus = '') {
        waVars['Nama Item'] = itemName;
        waVars['Status'] = itemStatus || @json($order->overallStatusLabel());
        const select = document.getElementById('wa-template-select');
        if (defaultCode) select.value = defaultCode;
        applyWaTemplate();
        document.getElementById('wa-modal').classList.remove('hidden');
    }

    function applyWaTemplate() {
        const code = document.getElementById('wa-template-select').value;
        const tpl = waTemplates.find(t => t.code === code) || waTemplates[0];
        let text = tpl ? tpl.body : '';
        for (const [k, v] of Object.entries(waVars)) {
            text = text.split('[' + k + ']').join(v);
        }
        document.getElementById('wa-message-body').value = text;
    }

    function launchWhatsApp() {
        const msg = document.getElementById('wa-message-body').value;
        const phone = @json($order->customer->whatsapp_number);
        const url = `https://wa.me/${phone}?text=${encodeURIComponent(msg)}`;
        window.open(url, '_blank', 'noopener,noreferrer');
    }

    function toggleActionMenu(id, btn, event) {
        event.stopPropagation();
        const menu = document.getElementById(id);
        const isHidden = menu.classList.contains('hidden');

        document.querySelectorAll('.action-dropdown').forEach(el => el.classList.add('hidden'));

        if (isHidden) {
            menu.classList.remove('hidden');
            const rect = btn.getBoundingClientRect();
            const menuWidth = menu.offsetWidth || 176;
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
