@extends('layouts.app')

@section('title', 'Edit Order — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Edit Order ({{ $order->order_number }})</h1>
        <a href="{{ route('orders.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition shrink-0">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-6">
        <form method="POST" action="{{ route('orders.update', $order) }}" class="space-y-6 text-sm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="customer_id" class="block text-xs font-semibold text-slate-700 mb-1">Pelanggan *</label>
                    <select id="customer_id" name="customer_id" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ (string) old('customer_id', $order->customer_id) === (string) $c->id ? 'selected' : '' }}>
                                {{ $c->name }}{{ $c->company_brand ? ' — ' . $c->company_brand : '' }} ({{ $c->whatsapp_number }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="category_id" class="block text-xs font-semibold text-slate-700 mb-1">Kategori Order *</label>
                    <select id="category_id" name="category_id" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string) old('category_id', $order->category_id) === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="order_date" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Order *</label>
                    <input id="order_date" type="date" name="order_date" value="{{ old('order_date', $order->order_date?->format('Y-m-d')) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label for="target_date" class="block text-xs font-semibold text-slate-700 mb-1">Target Selesai</label>
                    <input id="target_date" type="date" name="target_date" value="{{ old('target_date', $order->target_date?->format('Y-m-d')) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="title" class="block text-xs font-semibold text-slate-700 mb-1">Nama / Judul Order *</label>
                <input id="title" type="text" name="title" value="{{ old('title', $order->title) }}" required placeholder="Masukkan nama atau judul order"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
            </div>

            <div>
                <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1">Catatan Order</label>
                <textarea id="notes" name="notes" rows="2" placeholder="Tambahkan catatan atau instruksi umum order (opsional)"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">{{ old('notes', $order->notes) }}</textarea>
            </div>

            <!-- Daftar Item -->
            <div class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-100">
                    <h2 class="text-sm font-bold text-slate-800">Daftar Item / Sample</h2>
                    <button type="button" onclick="addItemRow()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-semibold transition">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                        </svg>
                        <span>Tambah Item</span>
                    </button>
                </div>

                <div id="items-container" class="space-y-3">
                    @foreach($order->items as $idx => $item)
                        <div class="p-4 rounded border border-slate-200 bg-slate-50/60 space-y-3 item-row">
                            <input type="hidden" name="items[{{ $idx }}][id]" value="{{ $item->id }}">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-emerald-800 uppercase">Item #{{ $idx + 1 }} ({{ $item->status->name }})</span>
                                <button type="button" onclick="removeItemRow(this)" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-sm">
                                <div class="sm:col-span-5">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Item / Sample *</label>
                                    <input type="text" name="items[{{ $idx }}][item_name]" value="{{ $item->item_name }}" required placeholder="Contoh: Sample Serum Vitamin C 30ml"
                                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-700 focus:outline-none">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kuantitas *</label>
                                    <input type="number" step="0.01" min="0.01" name="items[{{ $idx }}][quantity]" value="{{ $item->quantity }}" required placeholder="1"
                                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-700 focus:outline-none">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan *</label>
                                    <input type="text" name="items[{{ $idx }}][unit]" value="{{ $item->unit }}" required placeholder="sample / pcs / kg"
                                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-700 focus:outline-none">
                                </div>
                                <div class="sm:col-span-3">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Divisi Penanggung Jawab *</label>
                                    <select name="items[{{ $idx }}][division_id]" required
                                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-700 focus:outline-none">
                                        @foreach($divisions as $div)
                                            <option value="{{ $div->id }}" {{ $item->division_id === $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                <div>
                                    <label class="block font-semibold text-slate-700 mb-1">Target Selesai Item</label>
                                    <input type="date" name="items[{{ $idx }}][target_date]" value="{{ $item->target_date?->format('Y-m-d') }}"
                                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5">
                                </div>
                                <div>
                                    <label class="block font-semibold text-slate-700 mb-1">Catatan Item</label>
                                    <input type="text" name="items[{{ $idx }}][notes]" value="{{ $item->notes }}" placeholder="Catatan atau instruksi khusus untuk divisi (opsional)"
                                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end pt-3 border-t border-slate-100">
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const divisions = @json($divisions);
    let itemIndex = {{ $order->items->count() }};

    function addItemRow() {
        const container = document.getElementById('items-container');
        const idx = itemIndex++;
        const divOptions = divisions.map(d => `<option value="${d.id}">${d.name}</option>`).join('');

        const row = document.createElement('div');
        row.className = 'p-4 rounded border border-slate-200 bg-slate-50/60 space-y-3 item-row';
        row.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-emerald-800 uppercase">Item Baru #${idx + 1}</span>
                <button type="button" onclick="removeItemRow(this)" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-sm">
                <div class="sm:col-span-5">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Item / Sample *</label>
                    <input type="text" name="items[${idx}][item_name]" required placeholder="Contoh: Sample Serum Vitamin C 30ml"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kuantitas *</label>
                    <input type="number" step="0.01" min="0.01" name="items[${idx}][quantity]" value="1" required placeholder="1"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan *</label>
                    <input type="text" name="items[${idx}][unit]" value="sample" required placeholder="sample / pcs / kg"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Divisi Penanggung Jawab *</label>
                    <select name="items[${idx}][division_id]" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-700 focus:outline-none">${divOptions}</select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Target Selesai Item</label>
                    <input type="date" name="items[${idx}][target_date]" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Catatan Item</label>
                    <input type="text" name="items[${idx}][notes]" placeholder="Catatan atau instruksi khusus untuk divisi (opsional)"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5">
                </div>
            </div>
        `;
        container.appendChild(row);
    }

    function removeItemRow(btn) {
        if (document.querySelectorAll('.item-row').length <= 1) {
            alert('Minimal harus terdapat 1 item dalam order.');
            return;
        }
        btn.closest('.item-row').remove();
    }
</script>
@endpush
@endsection
