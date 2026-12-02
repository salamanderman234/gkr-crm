@extends('layouts.app')

@section('title', 'Riwayat Aktivitas — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Riwayat Aktivitas (Audit Log)</h1>
    </div>

    <!-- SB Admin Style Card -->
    <div class="bg-white rounded-md border border-slate-200 shadow-sm">
        <div class="p-3 sm:p-4 space-y-4">
            <!-- SB Admin DataTables Toolbar -->
            <form method="GET" action="{{ route('activity-logs.index') }}"
                  class="flex flex-col md:flex-row md:items-center justify-between gap-3 text-sm text-slate-600">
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
                           placeholder="No. order, item, catatan, atau pengguna..."
                           class="flex-1 min-w-0 md:w-80 rounded border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:border-emerald-700 focus:outline-none">
                    @if($q !== '')
                        <a href="{{ route('activity-logs.index', ['per_page' => $perPage]) }}"
                           class="shrink-0 px-3 py-1.5 rounded border border-slate-300 text-sm text-slate-600 hover:bg-slate-100 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <!-- SB Admin Bordered Table -->
            <div class="overflow-x-auto border border-slate-200 rounded">
                <table class="w-full text-sm text-left border-separate border-spacing-0">
                    <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-600">
                        <tr>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 w-12 text-center whitespace-nowrap border-b-2 border-r border-slate-200">No</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Waktu</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[200px] border-b-2 border-r border-slate-200">Order &amp; Item</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Divisi</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Perubahan Status</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[180px] border-b-2 border-r border-slate-200">Catatan</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-slate-200">Pengguna</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($statusLogs as $index => $log)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-emerald-50/30">
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-center text-slate-500 tabular-nums whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $statusLogs->firstItem() + $index }}</td>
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
                                <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada riwayat aktivitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Bottom Summary & Pagination -->
            <div class="pt-1">
                @if($statusLogs->hasPages())
                    {{ $statusLogs->links('partials.pagination') }}
                @else
                    <div class="text-sm text-slate-500 text-center sm:text-left">
                        Menampilkan <span class="font-semibold text-slate-700">{{ $statusLogs->firstItem() ?? 0 }}</span>–<span class="font-semibold text-slate-700">{{ $statusLogs->lastItem() ?? 0 }}</span>
                        dari <span class="font-semibold text-slate-700">{{ $statusLogs->total() }}</span> data
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
