@extends('layouts.app')

@section('title', 'Buat Invoice — ' . $order->order_number)

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Buat Invoice ({{ $order->order_number }})</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pelanggan: <strong>{{ $order->customer->name }}</strong>{{ $order->customer->company_brand ? ' — ' . $order->customer->company_brand : '' }}</p>
        </div>
        <a href="{{ route('invoices.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition shrink-0">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-6">
        <form method="POST" action="{{ route('invoices.store') }}" class="space-y-6 text-sm">
            @csrf
            <input type="hidden" name="order_id" value="{{ $order->id }}">

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="invoice_date" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Invoice *</label>
                    <input id="invoice_date" type="date" name="invoice_date" value="{{ old('invoice_date', date('Y-m-d')) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label for="due_date" class="block text-xs font-semibold text-slate-700 mb-1">Jatuh Tempo</label>
                    <input id="due_date" type="date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label for="discount_type" class="block text-xs font-semibold text-slate-700 mb-1">Jenis Diskon</label>
                    <select id="discount_type" name="discount_type" onchange="recalcTotals()"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                        <option value="none">Tanpa Diskon</option>
                        <option value="percent">Persen (%)</option>
                        <option value="fixed">Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label for="discount_value" class="block text-xs font-semibold text-slate-700 mb-1">Nilai Diskon</label>
                    <input id="discount_value" type="number" step="0.01" min="0" name="discount_value" value="{{ old('discount_value', 0) }}" oninput="recalcTotals()" placeholder="0"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
            </div>

            <div class="overflow-x-auto border border-slate-200 rounded">
                <table class="w-full text-sm text-left border-separate border-spacing-0">
                    <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-600">
                        <tr>
                            <th class="px-3 py-2.5 border-b-2 border-r border-slate-200">Deskripsi Item / Sample</th>
                            <th class="px-3 py-2.5 w-24 text-right border-b-2 border-r border-slate-200">Qty</th>
                            <th class="px-3 py-2.5 w-24 border-b-2 border-r border-slate-200">Satuan</th>
                            <th class="px-3 py-2.5 w-44 text-right border-b-2 border-r border-slate-200">Harga Satuan (Rp)</th>
                            <th class="px-3 py-2.5 w-44 text-right border-b-2 border-slate-200">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $idx => $item)
                            <tr class="inv-row odd:bg-white even:bg-slate-50/40">
                                <td class="px-3 py-2 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <input type="hidden" name="items[{{ $idx }}][order_item_id]" value="{{ $item->id }}">
                                    <input type="text" name="items[{{ $idx }}][description]" value="{{ $item->item_name }}" required placeholder="Deskripsi item"
                                           class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm">
                                </td>
                                <td class="px-3 py-2 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <input type="number" step="0.01" min="0.01" name="items[{{ $idx }}][quantity]" value="{{ $item->quantity }}" required oninput="recalcTotals()"
                                           class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-right qty-input">
                                </td>
                                <td class="px-3 py-2 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <input type="text" name="items[{{ $idx }}][unit]" value="{{ $item->unit }}" required placeholder="pcs"
                                           class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5">
                                </td>
                                <td class="px-3 py-2 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <input type="number" step="1" min="0" name="items[{{ $idx }}][unit_price]" value="0" required oninput="recalcTotals()" placeholder="0"
                                           class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-right price-input">
                                </td>
                                <td class="px-3 py-2 text-right font-semibold tabular-nums line-total border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">Rp 0</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-4 rounded bg-slate-50 border border-slate-200">
                <div class="space-y-3">
                    <div>
                        <label for="tax_percent" class="block text-xs font-semibold text-slate-700 mb-1">PPN / Pajak (%)</label>
                        <input id="tax_percent" type="number" step="0.1" min="0" name="tax_percent" value="{{ old('tax_percent', $defaultTax) }}" oninput="recalcTotals()" placeholder="11"
                               class="w-32 rounded-lg border border-slate-300 bg-white px-3 py-2">
                    </div>
                    <div>
                        <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1">Catatan / Syarat Pembayaran</label>
                        <textarea id="notes" name="notes" rows="2" placeholder="Contoh: DP 50% di awal, pelunasan sebelum pengiriman (opsional)"
                                  class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="space-y-2 md:text-right">
                    <div class="flex justify-between md:justify-end gap-8"><span class="text-slate-500">Subtotal:</span> <strong id="lbl-subtotal" class="tabular-nums">Rp 0</strong></div>
                    <div class="flex justify-between md:justify-end gap-8"><span class="text-slate-500">Diskon:</span> <strong id="lbl-discount" class="tabular-nums">Rp 0</strong></div>
                    <div class="flex justify-between md:justify-end gap-8"><span class="text-slate-500">Pajak:</span> <strong id="lbl-tax" class="tabular-nums">Rp 0</strong></div>
                    <div class="flex justify-between md:justify-end gap-8 pt-2 border-t border-slate-200 text-lg">
                        <span class="font-bold text-slate-900">Grand Total:</span>
                        <strong id="lbl-total" class="text-emerald-800 tabular-nums">Rp 0</strong>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-3 border-t border-slate-100">
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    <span>Terbitkan Invoice</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function fmtRp(val) {
        return 'Rp ' + Math.round(val).toLocaleString('id-ID');
    }

    function recalcTotals() {
        let subtotal = 0;
        document.querySelectorAll('.inv-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const lineTotal = qty * price;
            subtotal += lineTotal;
            row.querySelector('.line-total').textContent = fmtRp(lineTotal);
        });

        const dType = document.getElementById('discount_type').value;
        const dVal = parseFloat(document.getElementById('discount_value').value) || 0;
        let discount = 0;
        if (dType === 'percent') discount = (subtotal * dVal) / 100;
        else if (dType === 'fixed') discount = Math.min(subtotal, dVal);

        const base = Math.max(0, subtotal - discount);
        const taxPct = parseFloat(document.getElementById('tax_percent').value) || 0;
        const taxAmt = (base * taxPct) / 100;
        const total = base + taxAmt;

        document.getElementById('lbl-subtotal').textContent = fmtRp(subtotal);
        document.getElementById('lbl-discount').textContent = '- ' + fmtRp(discount);
        document.getElementById('lbl-tax').textContent = fmtRp(taxAmt);
        document.getElementById('lbl-total').textContent = fmtRp(total);
    }

    recalcTotals();
</script>
@endpush
@endsection
