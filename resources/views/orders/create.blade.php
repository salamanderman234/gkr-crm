@extends('layouts.app')

@section('title', 'Tambah Order — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Tambah Order</h1>
        <a href="{{ route('orders.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition shrink-0">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-6">
        <form method="POST" action="{{ route('orders.store') }}" enctype="multipart/form-data" class="space-y-6 text-sm">
            @csrf

            <!-- Data Pelanggan -->
            <div class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-2 border-b border-slate-100">
                    <h2 class="text-sm font-bold text-slate-800">1. Data Pelanggan</h2>
                    <div class="inline-flex rounded-lg border border-slate-300 bg-slate-100 p-1 gap-1 text-xs font-semibold">
                        <label class="cursor-pointer">
                            <input type="radio" name="customer_mode" value="existing" {{ old('customer_mode', 'existing') === 'existing' ? 'checked' : '' }} onchange="toggleCustomerMode('existing')" class="sr-only peer">
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-md transition text-slate-700 hover:text-slate-900 peer-checked:bg-emerald-800 peer-checked:text-white peer-checked:shadow-sm">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>Pilih Pelanggan</span>
                            </span>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="customer_mode" value="new" {{ old('customer_mode') === 'new' ? 'checked' : '' }} onchange="toggleCustomerMode('new')" class="sr-only peer">
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-md transition text-slate-700 hover:text-slate-900 peer-checked:bg-emerald-800 peer-checked:text-white peer-checked:shadow-sm">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                                <span>+ Pelanggan Baru</span>
                            </span>
                        </label>
                    </div>
                </div>

                <div id="existing-customer-box" class="{{ old('customer_mode') === 'new' ? 'hidden' : '' }}">
                    <label for="customer_id" class="block text-xs font-semibold text-slate-700 mb-1">Pelanggan *</label>
                    <select id="customer_id" name="customer_id"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                        <option value="">-- Pilih pelanggan yang sudah terdaftar --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ (string) old('customer_id', $selectedCustomerId) === (string) $c->id ? 'selected' : '' }}>
                                {{ $c->name }}{{ $c->company_brand ? ' — ' . $c->company_brand : '' }} ({{ $c->whatsapp_number }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="new-customer-box" class="{{ old('customer_mode') === 'new' ? '' : 'hidden' }} grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nc_name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Pelanggan *</label>
                        <input id="nc_name" type="text" name="new_customer[name]" value="{{ old('new_customer.name') }}" placeholder="Masukkan nama lengkap atau PIC"
                               class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                    </div>
                    <div>
                        <label for="nc_brand" class="block text-xs font-semibold text-slate-700 mb-1">Nama Perusahaan / Brand</label>
                        <input id="nc_brand" type="text" name="new_customer[company_brand]" value="{{ old('new_customer.company_brand') }}" placeholder="Contoh: Nusa Botanical Skincare (opsional)"
                               class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                    </div>
                    <div>
                        <label for="nc_wa" class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp *</label>
                        <input id="nc_wa" type="text" name="new_customer[whatsapp_number]" value="{{ old('new_customer.whatsapp_number') }}" placeholder="081234567890"
                               class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                    </div>
                    <div>
                        <label for="nc_email" class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                        <input id="nc_email" type="email" name="new_customer[email]" value="{{ old('new_customer.email') }}" placeholder="nama@perusahaan.com (opsional)"
                               class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="nc_address" class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                        <input id="nc_address" type="text" name="new_customer[address]" value="{{ old('new_customer.address') }}" placeholder="Masukkan alamat lengkap (opsional)"
                               class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Informasi Order -->
            <div class="space-y-4">
                <h2 class="text-sm font-bold text-slate-800 pb-2 border-b border-slate-100">2. Informasi Utama Order</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="order_date" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Order *</label>
                        <input id="order_date" type="date" name="order_date" value="{{ old('order_date', date('Y-m-d')) }}" required
                               class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                    </div>
                    <div>
                        <label for="category_id" class="block text-xs font-semibold text-slate-700 mb-1">Kategori Order *</label>
                        <select id="category_id" name="category_id" required
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                            <option value="">-- Pilih kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) old('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="target_date" class="block text-xs font-semibold text-slate-700 mb-1">Target Selesai</label>
                        <input id="target_date" type="date" name="target_date" value="{{ old('target_date') }}"
                               class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="title" class="block text-xs font-semibold text-slate-700 mb-1">Nama / Judul Order *</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Pengembangan 5 Sample Seri Skincare Herbal"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1">Catatan Order</label>
                        <textarea id="notes" name="notes" rows="2" placeholder="Tambahkan catatan atau instruksi umum order (opsional)"
                                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">{{ old('notes') }}</textarea>
                    </div>
                    <div>
                        <label for="order_attachments" class="block text-xs font-semibold text-slate-700 mb-1">Lampiran Order (Opsional, maks 10MB)</label>
                        <input id="order_attachments" type="file" name="order_attachments[]" multiple
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-600 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 file:font-semibold file:cursor-pointer">
                    </div>
                </div>
            </div>

            <!-- Daftar Item -->
            <div class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-100">
                    <h2 class="text-sm font-bold text-slate-800">3. Daftar Item / Sample &amp; Penugasan Divisi</h2>
                    <button type="button" onclick="addItemRow()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-semibold transition">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                        </svg>
                        <span>Tambah Item</span>
                    </button>
                </div>

                <div id="items-container" class="space-y-3"></div>
            </div>

            <div class="flex justify-end pt-3 border-t border-slate-100">
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    <span>Simpan Order</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const divisions = @json($divisions);
    const categories = @json($categories);
    let itemIndex = 0;

    function toggleCustomerMode(mode) {
        document.getElementById('existing-customer-box').classList.toggle('hidden', mode !== 'existing');
        document.getElementById('new-customer-box').classList.toggle('hidden', mode !== 'new');
    }

    function addItemRow() {
        const container = document.getElementById('items-container');
        const idx = itemIndex++;
        const divOptions = divisions.map(d => `<option value="${d.id}">${d.name}</option>`).join('');
        const catOptions = `<option value="">Ikuti Kategori Order</option>` + categories.map(c => `<option value="${c.id}">${c.name}</option>`).join('');

        const row = document.createElement('div');
        row.className = 'p-4 rounded border border-slate-200 bg-slate-50/60 space-y-3 item-row';
        row.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-emerald-800 uppercase">Item #${idx + 1}</span>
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
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kategori Item</label>
                    <select name="items[${idx}][category_id]" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5">${catOptions}</select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Target Selesai Item</label>
                    <input type="date" name="items[${idx}][target_date]" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Lampiran Item</label>
                    <input type="file" name="items[${idx}][attachment]" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-600 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 file:font-semibold file:cursor-pointer">
                </div>
            </div>
            <div class="text-xs">
                <input type="text" name="items[${idx}][notes]" placeholder="Catatan atau instruksi khusus untuk divisi (opsional)"
                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 focus:border-emerald-700 focus:outline-none">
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

    addItemRow();
</script>
@endpush
@endsection
