@extends('layouts.app')

@section('title', 'Detail Pelanggan — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Detail Pelanggan</h1>
        <a href="{{ route('customers.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition shrink-0">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-6">
        <div class="space-y-4 text-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Pelanggan *</label>
                    <input id="name" type="text" value="{{ $customer->name }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
                <div>
                    <label for="company_brand" class="block text-xs font-semibold text-slate-700 mb-1">Nama Perusahaan / Brand</label>
                    <input id="company_brand" type="text" value="{{ $customer->company_brand ?? '-' }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="whatsapp_number" class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp *</label>
                    <input id="whatsapp_number" type="text" value="{{ $customer->whatsapp_number }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                    <input id="email" type="email" value="{{ $customer->email ?? '-' }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
            </div>

            <div>
                <label for="address" class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                <textarea id="address" rows="2" disabled
                          class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">{{ $customer->address ?? '-' }}</textarea>
            </div>

            <div>
                <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1">Catatan Pelanggan</label>
                <textarea id="notes" rows="2" disabled
                          class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">{{ $customer->notes ?? '-' }}</textarea>
            </div>

            @if(auth()->user()->isAdmin())
                <div class="flex justify-end pt-3 border-t border-slate-100">
                    <a href="{{ route('customers.edit', $customer) }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold shadow-sm transition">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span>Edit Pelanggan</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
