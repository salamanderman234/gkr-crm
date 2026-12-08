@extends('layouts.app')

@section('title', 'Riwayat Aktivitas — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Riwayat Aktivitas</h1>
    </div>

    <!-- SB Admin Style Card -->
    <div class="bg-white rounded-md border border-slate-200 shadow-sm">
        <div class="p-3 sm:p-4 space-y-4">
            @if(!auth()->user()->isDivision())
                <div class="flex flex-wrap items-center gap-1.5 pb-3 border-b border-slate-200">
                    <span class="text-sm font-medium text-slate-600 mr-1">Kategori:</span>
                    @foreach(['status' => 'Status Item', 'revisions' => 'Revisi Invoice', 'crm' => 'Interaksi & Keluhan CRM'] as $k => $v)
                        <a href="{{ route('activity-logs.index', array_filter(['tab' => $k, 'q' => $q, 'per_page' => $perPage])) }}"
                           class="px-3 py-1.5 rounded text-xs font-semibold transition {{ $tab === $k ? 'bg-emerald-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $v }}
                        </a>
                    @endforeach
                </div>
            @endif

            <!-- SB Admin DataTables Toolbar -->
            <form method="GET" action="{{ route('activity-logs.index') }}"
                  class="flex flex-col md:flex-row md:items-center justify-between gap-3 text-sm text-slate-600">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="flex items-center gap-2">
                    <span>Tampilkan</span>
                    <select name="per_page" onchange="this.form.submit()"
                            class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">
                        @foreach([10, 25, 50] as $opt)
                            <option value="{{ $opt }}" {{ $perPage === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                    <span>data</span>
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto">
                    <label for="q" class="text-sm font-medium text-slate-600 shrink-0">Cari:</label>
                    <input id="q" type="text" name="q" value="{{ $q }}"
                           placeholder="Cari aktivitas..."
                           class="flex-1 min-w-0 md:w-80 rounded border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:border-emerald-700 focus:outline-none">
                    @if($q !== '')
                        <a href="{{ route('activity-logs.index', ['tab' => $tab, 'per_page' => $perPage]) }}"
                           class="shrink-0 px-3 py-1.5 rounded border border-slate-300 text-sm text-slate-600 hover:bg-slate-100 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            @if($tab === 'revisions')
                @php $paginator = $invoiceRevisions; @endphp
                <div class="overflow-x-auto border border-slate-200 rounded">
                    <table class="w-full text-sm text-left border-separate border-spacing-0">
                        <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-600">
                            <tr>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Waktu</th>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Invoice &amp; Versi</th>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[180px] border-b-2 border-r border-slate-200">Pelanggan / Order</th>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[200px] border-b-2 border-r border-slate-200">Alasan Revisi</th>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-slate-200">Pengguna</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($invoiceRevisions as $rev)
                                <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-emerald-50/30">
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-xs text-slate-500 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $rev->created_at?->format('d M Y H:i') }}</td>
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                        <a href="{{ route('invoices.show', $rev->invoice) }}" class="font-bold text-emerald-800 hover:underline tabular-nums">{{ $rev->invoice->invoice_number }}</a>
                                        <span class="ml-1 px-1.5 py-0.5 rounded bg-slate-100 text-xs font-semibold text-slate-700">v{{ $rev->version }}</span>
                                    </td>
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                        <div class="font-semibold text-slate-900">{{ $rev->invoice->order->customer->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $rev->invoice->order->order_number }}</div>
                                    </td>
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-slate-600 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $rev->change_reason }}</td>
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap text-slate-700 border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $rev->revisedBy?->full_name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada riwayat revisi invoice.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @elseif($tab === 'crm')
                @php $paginator = $crmInteractions; @endphp
                <div class="overflow-x-auto border border-slate-200 rounded">
                    <table class="w-full text-sm text-left border-separate border-spacing-0">
                        <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-600">
                            <tr>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Waktu</th>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[160px] border-b-2 border-r border-slate-200">Pelanggan</th>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Jenis &amp; Kanal</th>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[220px] border-b-2 border-r border-slate-200">Ringkasan</th>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-slate-200">Pengguna</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($crmInteractions as $ci)
                                <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-emerald-50/30">
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-xs text-slate-500 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $ci->created_at?->format('d M Y H:i') }}</td>
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                        <a href="{{ route('customers.show', $ci->customer) }}" class="font-semibold text-emerald-800 hover:underline">{{ $ci->customer->name }}</a>
                                        @if($ci->order)
                                            <div class="text-xs text-slate-500">{{ $ci->order->order_number }}</div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                        <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $ci->interaction_type === 'complaint' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-sky-50 text-sky-700 border border-sky-200' }}">
                                            {{ match($ci->interaction_type) { 'follow_up' => 'Follow Up', 'complaint' => 'Keluhan', 'consultation' => 'Konsultasi', default => 'Catatan' } }}
                                        </span>
                                        <span class="text-xs text-slate-500 uppercase ml-1">{{ $ci->channel }}</span>
                                    </td>
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-slate-600 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $ci->summary }}</td>
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap text-slate-700 border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $ci->createdBy?->full_name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada riwayat interaksi CRM.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                @php $paginator = $statusLogs; @endphp
                <div class="overflow-x-auto border border-slate-200 rounded">
                    <table class="w-full text-sm text-left border-separate border-spacing-0">
                        <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-600">
                            <tr>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Waktu</th>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[200px] border-b-2 border-r border-slate-200">Order &amp; Item</th>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Divisi</th>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Perubahan Status</th>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[180px] border-b-2 border-r border-slate-200">Catatan</th>
                                <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-slate-200">Pengguna</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($statusLogs as $log)
                                <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-emerald-50/30">
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-xs text-slate-500 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $log->created_at?->format('d M Y H:i') }}</td>
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                        <div class="font-bold text-emerald-800 tabular-nums">{{ $log->order->order_number }}</div>
                                        <div class="font-medium text-slate-800">{{ $log->orderItem->item_name }}</div>
                                    </td>
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap text-slate-600 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $log->division?->name ?? '-' }}</td>
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                        <span class="text-slate-500">{{ $log->fromStatus?->name ?? 'Baru' }} →</span>
                                        <strong class="text-emerald-800">{{ $log->toStatus->name }}</strong>
                                    </td>
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-slate-600 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $log->note ?? '-' }}</td>
                                    <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap text-slate-700 border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $log->changedByUser->full_name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada riwayat aktivitas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            @include('partials.pagination', ['paginator' => $paginator])
        </div>
    </div>
</div>
@endsection
