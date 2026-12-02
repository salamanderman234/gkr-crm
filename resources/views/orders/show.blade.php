@extends('layouts.app')

@section('title', 'Detail Order — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Detail Order</h1>
        <a href="{{ route('orders.index') }}"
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
                                <th class="px-3 py-2.5 border-b-2 border-slate-200">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $idx => $item)
                                <tr class="odd:bg-white even:bg-slate-50/40">
                                    <td class="px-3 py-2.5 text-center text-slate-500 tabular-nums border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $idx + 1 }}</td>
                                    <td class="px-3 py-2.5 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                        <div class="font-semibold text-slate-900">{{ $item->item_name }}</div>
                                        @if($item->notes)
                                            <div class="text-xs text-slate-500">{{ $item->notes }}</div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2.5 text-center tabular-nums whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $item->quantity }} {{ $item->unit }}</td>
                                    <td class="px-3 py-2.5 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $item->division->name }}</td>
                                    <td class="px-3 py-2.5 whitespace-nowrap border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $item->status->name }}</td>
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
@endsection
