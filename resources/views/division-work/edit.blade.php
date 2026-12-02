@extends('layouts.app')

@section('title', 'Update Status Item — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Update Status Pekerjaan</h1>
        <a href="{{ route('division-work.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition shrink-0">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-6">
        <form method="POST" action="{{ route('division-work.update-status', $orderItem) }}" class="space-y-4 text-sm">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Order</label>
                    <input type="text" value="{{ $orderItem->order->order_number }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 font-semibold text-slate-700 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Item / Sample</label>
                    <input type="text" value="{{ $orderItem->item_name }} ({{ $orderItem->quantity }} {{ $orderItem->unit }})" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Divisi</label>
                    <input type="text" value="{{ $orderItem->division->name }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
            </div>

            <div>
                <label for="status_id" class="block text-xs font-semibold text-slate-700 mb-1">Status Pengerjaan Terbaru *</label>
                <select id="status_id" name="status_id" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                    @foreach($statuses as $st)
                        <option value="{{ $st->id }}" {{ (string) old('status_id', $orderItem->status_id) === (string) $st->id ? 'selected' : '' }}>
                            {{ $st->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="note" class="block text-xs font-semibold text-slate-700 mb-1">Catatan Progres / Alasan Penundaan atau Pembatalan</label>
                <textarea id="note" name="note" rows="3" placeholder="Tuliskan catatan progres, kendala bahan baku, atau alasan pembatalan (opsional)"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">{{ old('note') }}</textarea>
            </div>

            <div class="flex justify-end pt-3 border-t border-slate-100">
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    <span>Simpan Status</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
