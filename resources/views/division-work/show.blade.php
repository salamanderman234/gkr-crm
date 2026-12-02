@extends('layouts.app')

@section('title', 'Detail Pekerjaan Divisi — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Detail Item Pekerjaan</h1>
        <a href="{{ route('division-work.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition shrink-0">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-6">
        <div class="space-y-6 text-sm">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Order</label>
                    <input type="text" value="{{ $orderItem->order->order_number }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 font-semibold text-slate-700 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pelanggan</label>
                    <input type="text" value="{{ $orderItem->order->customer->name }}{{ $orderItem->order->customer->company_brand ? ' — ' . $orderItem->order->customer->company_brand : '' }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Divisi Penanggung Jawab</label>
                    <input type="text" value="{{ $orderItem->division->name }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Item / Sample</label>
                    <input type="text" value="{{ $orderItem->item_name }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 font-semibold text-slate-700 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kuantitas &amp; Satuan</label>
                    <input type="text" value="{{ $orderItem->quantity }} {{ $orderItem->unit }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status Terkini</label>
                    <input type="text" value="{{ $orderItem->status->name }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 font-semibold text-slate-700 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Target Selesai</label>
                    <input type="text" value="{{ ($orderItem->target_date ?? $orderItem->order->target_date)?->format('d M Y') ?? '-' }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Order</label>
                    <input type="text" value="{{ $orderItem->order->title }}" disabled
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Item</label>
                <textarea rows="2" disabled
                          class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">{{ $orderItem->notes ?? '-' }}</textarea>
            </div>

            @if($orderItem->attachments->isNotEmpty())
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Lampiran Item</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($orderItem->attachments as $att)
                            <a href="{{ route('attachments.download', $att) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-slate-200 bg-slate-50 text-xs font-medium text-emerald-800 hover:bg-slate-100">
                                {{ $att->file_name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Audit Log Item -->
            <div class="space-y-2">
                <label class="block text-xs font-semibold text-slate-700">Riwayat Perubahan Status Item</label>
                <div class="overflow-x-auto border border-slate-200 rounded">
                    <table class="w-full text-xs text-left border-separate border-spacing-0">
                        <thead class="bg-slate-50 uppercase font-bold text-slate-600">
                            <tr>
                                <th class="px-3 py-2 border-b-2 border-r border-slate-200">Waktu</th>
                                <th class="px-3 py-2 border-b-2 border-r border-slate-200">Perubahan Status</th>
                                <th class="px-3 py-2 border-b-2 border-r border-slate-200">Catatan</th>
                                <th class="px-3 py-2 border-b-2 border-slate-200">Oleh</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orderItem->statusLogs as $log)
                                <tr class="odd:bg-white even:bg-slate-50/40">
                                    <td class="px-3 py-2 whitespace-nowrap text-slate-500 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $log->created_at?->format('d M Y H:i') }}</td>
                                    <td class="px-3 py-2 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                        <span class="text-slate-500">{{ $log->fromStatus?->name ?? 'Baru' }} →</span>
                                        <strong class="text-emerald-800">{{ $log->toStatus->name }}</strong>
                                    </td>
                                    <td class="px-3 py-2 text-slate-600 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $log->note ?? '-' }}</td>
                                    <td class="px-3 py-2 whitespace-nowrap border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $log->changedByUser->full_name }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-3 py-4 text-center text-slate-500">Belum ada riwayat perubahan status.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if(auth()->user()->isAdmin() || auth()->user()->isDivision())
                <div class="flex justify-end pt-3 border-t border-slate-100">
                    <a href="{{ route('division-work.edit', $orderItem) }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold shadow-sm transition">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span>Update Status</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
