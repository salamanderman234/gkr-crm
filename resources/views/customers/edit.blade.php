@extends('layouts.app')

@section('title', 'Edit Pelanggan — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Edit Pelanggan</h1>
        <a href="{{ route('customers.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition shrink-0">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-6">
        <form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-4 text-sm">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Pelanggan *</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $customer->name) }}" required placeholder="Masukkan nama lengkap atau PIC"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label for="company_brand" class="block text-xs font-semibold text-slate-700 mb-1">Nama Perusahaan / Brand</label>
                    <input id="company_brand" type="text" name="company_brand" value="{{ old('company_brand', $customer->company_brand) }}" placeholder="Contoh: Nusa Botanical Skincare (opsional)"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="whatsapp_number" class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp *</label>
                    <input id="whatsapp_number" type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $customer->whatsapp_number) }}" required placeholder="081234567890"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $customer->email) }}" placeholder="nama@perusahaan.com (opsional)"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="address" class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                <textarea id="address" name="address" rows="2" placeholder="Masukkan alamat lengkap pengiriman atau penagihan (opsional)"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">{{ old('address', $customer->address) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="segment" class="block text-xs font-semibold text-slate-700 mb-1">Segmen Pelanggan (Differentiate)</label>
                    <select id="segment" name="segment"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 bg-white focus:border-emerald-700 focus:outline-none">
                        <option value="">-- Pilih Segmen (opsional) --</option>
                        @foreach(['Maklon Reguler', 'OEM / Brand Besar', 'UMKM / Reseller', 'VIP / Prioritas', 'Prospek Baru'] as $seg)
                            <option value="{{ $seg }}" {{ old('segment', $customer->segment) === $seg ? 'selected' : '' }}>{{ $seg }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="preferences" class="block text-xs font-semibold text-slate-700 mb-1">Preferensi &amp; Kebutuhan Khusus (Customize)</label>
                    <input id="preferences" type="text" name="preferences" value="{{ old('preferences', $customer->preferences) }}" placeholder="Contoh: Bebas paraben, kemasan botol kaca 30ml (opsional)"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1">Catatan Pelanggan</label>
                <textarea id="notes" name="notes" rows="2" placeholder="Tambahkan catatan khusus terkait pelayanan pelanggan (opsional)"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">{{ old('notes', $customer->notes) }}</textarea>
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
@endsection
