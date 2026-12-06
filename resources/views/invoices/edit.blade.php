@extends('layouts.app')

@section('title', 'Revisi Invoice — ' . $invoice->invoice_number)

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Revisi Invoice {{ $invoice->invoice_number }} (v{{ $invoice->version + 1 }})</h1>
        <a href="{{ route('invoices.show', $invoice) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition shrink-0">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-6">
        <form method="POST" action="{{ route('invoices.update', $invoice) }}" class="space-y-5 text-sm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="invoice_date" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Invoice *</label>
                    <input id="invoice_date" type="date" name="invoice_date" value="{{ old('invoice_date', $invoice->invoice_date?->format('Y-m-d')) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label for="due_date" class="block text-xs font-semibold text-slate-700 mb-1">Jatuh Tempo</label>
                    <input id="due_date" type="date" name="due_date" value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label for="tax_percent" class="block text-xs font-semibold text-slate-700 mb-1">Pajak PPN (%) *</label>
                    <input id="tax_percent" type="number" step="0.1" min="0" name="tax_percent" value="{{ old('tax_percent', $invoice->tax_percent) }}" required placeholder="11"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="discount_type" class="block text-xs font-semibold text-slate-700 mb-1">Jenis Diskon</label>
                    <select id="discount_type" name="discount_type" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                        <option value="none" {{ $invoice->discount_type === 'none' ? 'selected' : '' }}>Tanpa Diskon</option>
                        <option value="percent" {{ $invoice->discount_type === 'percent' ? 'selected' : '' }}>Persen (%)</option>
                        <option value="fixed" {{ $invoice->discount_type === 'fixed' ? 'selected' : '' }}>Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label for="discount_value" class="block text-xs font-semibold text-slate-700 mb-1">Nilai Diskon</label>
                    <input id="discount_value" type="number" step="0.01" min="0" name="discount_value" value="{{ old('discount_value', $invoice->discount_value) }}" placeholder="0"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
            </div>

            <div class="overflow-x-auto border border-slate-200 rounded">
                <table class="w-full text-sm text-left border-separate border-spacing-0">
                    <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-600">
                        <tr>
                            <th class="px-3 py-2.5 border-b-2 border-r border-slate-200">Deskripsi Item</th>
                            <th class="px-3 py-2.5 w-24 text-right border-b-2 border-r border-slate-200">Qty</th>
                            <th class="px-3 py-2.5 w-24 border-b-2 border-r border-slate-200">Satuan</th>
                            <th class="px-3 py-2.5 w-44 text-right border-b-2 border-slate-200">Harga Satuan (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->items as $idx => $item)
                            <tr class="odd:bg-white even:bg-slate-50/40">
                                <td class="px-3 py-2 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <input type="hidden" name="items[{{ $idx }}][order_item_id]" value="{{ $item->order_item_id }}">
                                    <input type="text" name="items[{{ $idx }}][description]" value="{{ $item->description }}" required placeholder="Deskripsi item"
                                           class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm">
                                </td>
                                <td class="px-3 py-2 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <input type="number" step="0.01" min="0.01" name="items[{{ $idx }}][quantity]" value="{{ $item->quantity }}" required
                                           class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-right">
                                </td>
                                <td class="px-3 py-2 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <input type="text" name="items[{{ $idx }}][unit]" value="{{ $item->unit }}" required placeholder="pcs"
                                           class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5">
                                </td>
                                <td class="px-3 py-2 border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <input type="number" step="1" min="0" name="items[{{ $idx }}][unit_price]" value="{{ $item->unit_price }}" required placeholder="0"
                                           class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-right">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>
                <label for="change_reason" class="block text-xs font-semibold text-slate-700 mb-1">Alasan Revisi *</label>
                <input id="change_reason" type="text" name="change_reason" required placeholder="Contoh: Penyesuaian harga satuan sample / diskon partner"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
            </div>

            <div>
                <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1">Catatan Invoice</label>
                <textarea id="notes" name="notes" rows="2" placeholder="Syarat & ketentuan pembayaran (opsional)"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">{{ old('notes', $invoice->notes) }}</textarea>
            </div>

            <div class="flex justify-end pt-3 border-t border-slate-100">
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    <span>Simpan Revisi v{{ $invoice->version + 1 }}</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
