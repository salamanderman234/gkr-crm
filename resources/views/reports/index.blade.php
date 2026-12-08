@extends('layouts.app')

@section('title', 'Laporan Operasional — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Laporan Operasional &amp; Analitik</h1>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('reports.export.excel', request()->query()) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold shadow-sm transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Export Excel (.xlsx)</span>
            </a>
            <a href="{{ route('reports.export.pdf', request()->query()) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold shadow-sm transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4">
            <div class="text-xs font-medium text-slate-500">Total Order (Terfilter)</div>
            <div class="text-2xl font-bold text-slate-800 tabular-nums mt-1">{{ $summary['total_orders'] }}</div>
            <div class="text-[11px] text-slate-500 mt-0.5">{{ $summary['completed_orders'] }} selesai • {{ $summary['in_progress_orders'] }} proses</div>
        </div>
        <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4">
            <div class="text-xs font-medium text-slate-500">Order Melewati Target (Overdue)</div>
            <div class="text-2xl font-bold {{ $summary['overdue_orders'] > 0 ? 'text-rose-600' : 'text-emerald-700' }} tabular-nums mt-1">{{ $summary['overdue_orders'] }}</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Order aktif melewati deadline</div>
        </div>
        <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4">
            <div class="text-xs font-medium text-slate-500">Total Nilai Tagihan</div>
            <div class="text-xl font-bold text-emerald-800 tabular-nums mt-1">{{ \App\Services\CrmService::formatRupiah($summary['total_invoiced']) }}</div>
        </div>
        <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4">
            <div class="text-xs font-medium text-slate-500">Total Pembayaran Diterima</div>
            <div class="text-xl font-bold text-sky-700 tabular-nums mt-1">{{ \App\Services\CrmService::formatRupiah($summary['total_paid']) }}</div>
        </div>
    </div>

    <!-- Division Workload & Bottleneck Analytics -->
    <div class="bg-white rounded-md border border-slate-200 shadow-sm p-3 sm:p-4 space-y-3">
        <h2 class="font-bold text-sm text-slate-800">Analitik Beban Kerja &amp; Bottleneck Divisi</h2>
        <div class="overflow-x-auto border border-slate-200 rounded">
            <table class="w-full text-xs text-left border-separate border-spacing-0">
                <thead class="bg-slate-50 uppercase font-bold text-slate-600">
                    <tr>
                        <th class="px-4 py-2.5 border-b-2 border-r border-slate-200">Divisi</th>
                        <th class="px-4 py-2.5 text-center border-b-2 border-r border-slate-200">Total Item</th>
                        <th class="px-4 py-2.5 text-center border-b-2 border-r border-slate-200">Aktif</th>
                        <th class="px-4 py-2.5 text-center border-b-2 border-r border-slate-200">Selesai</th>
                        <th class="px-4 py-2.5 text-center border-b-2 border-r border-slate-200">Terlambat (Overdue)</th>
                        <th class="px-4 py-2.5 text-center border-b-2 border-slate-200">Menunggu Bahan Baku</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($divisionStats as $ds)
                        <tr class="odd:bg-white even:bg-slate-50/40">
                            <td class="px-4 py-2 font-semibold text-slate-900 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $ds['division'] }}</td>
                            <td class="px-4 py-2 text-center tabular-nums border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $ds['total'] }}</td>
                            <td class="px-4 py-2 text-center tabular-nums text-sky-700 font-semibold border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $ds['active'] }}</td>
                            <td class="px-4 py-2 text-center tabular-nums text-emerald-700 font-semibold border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $ds['completed'] }}</td>
                            <td class="px-4 py-2 text-center tabular-nums font-semibold {{ $ds['overdue'] > 0 ? 'text-rose-600' : 'text-slate-500' }} border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $ds['overdue'] }}</td>
                            <td class="px-4 py-2 text-center tabular-nums font-semibold {{ $ds['waiting_material'] > 0 ? 'text-amber-700' : 'text-slate-500' }} border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $ds['waiting_material'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Filter & Order Recap Table -->
    <div class="bg-white rounded-md border border-slate-200 shadow-sm">
        <div class="p-3 sm:p-4 space-y-4">
            <form method="GET" action="{{ route('reports.index') }}" class="space-y-3 text-sm text-slate-600">
                <div class="flex flex-col lg:flex-row lg:items-center gap-2.5 pb-3 border-b border-slate-200">
                    <span class="text-sm font-medium text-slate-600 shrink-0">Filter:</span>
                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2">
                        <input type="date" name="date_from" value="{{ request('date_from') }}" onchange="this.form.submit()" title="Dari Tanggal"
                               class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">
                        <input type="date" name="date_to" value="{{ request('date_to') }}" onchange="this.form.submit()" title="Sampai Tanggal"
                               class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">
                        <select name="category_id" onchange="this.form.submit()"
                                class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <select name="division_id" onchange="this.form.submit()"
                                class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">
                            <option value="">Semua Divisi</option>
                            @foreach($divisions as $div)
                                <option value="{{ $div->id }}" {{ (string) request('division_id') === (string) $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                            @endforeach
                        </select>
                        <select name="overall_status" onchange="this.form.submit()"
                                class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">
                            <option value="">Semua Status</option>
                            <option value="dalam_proses" {{ request('overall_status') === 'dalam_proses' ? 'selected' : '' }}>Dalam Proses</option>
                            <option value="selesai" {{ request('overall_status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ request('overall_status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                        <select name="customer_id" onchange="this.form.submit()"
                                class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">
                            <option value="">Semua Pelanggan</option>
                            @foreach($customers as $cust)
                                <option value="{{ $cust->id }}" {{ (string) request('customer_id') === (string) $cust->id ? 'selected' : '' }}>{{ $cust->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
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
                    @if(request()->hasAny(['date_from', 'date_to', 'category_id', 'division_id', 'overall_status', 'customer_id']))
                        <a href="{{ route('reports.index', ['per_page' => $perPage]) }}"
                           class="px-3 py-1.5 rounded border border-slate-300 text-sm text-slate-600 hover:bg-slate-100 transition">
                            Reset Filter
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto border border-slate-200 rounded">
                <table class="w-full text-sm text-left border-separate border-spacing-0">
                    <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-600">
                        <tr>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">No. Order</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[160px] border-b-2 border-r border-slate-200">Pelanggan</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[180px] border-b-2 border-r border-slate-200">Judul &amp; Progres</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Status</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-right whitespace-nowrap border-b-2 border-slate-200">Invoice / Tagihan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $ord)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-emerald-50/30">
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <a href="{{ route('orders.show', $ord) }}" class="font-bold text-emerald-800 hover:underline tabular-nums">{{ $ord->order_number }}</a>
                                    <div class="text-xs text-slate-500">{{ $ord->order_date?->format('d M Y') }}</div>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <div class="font-semibold text-slate-900">{{ $ord->customer->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $ord->category?->name ?? '-' }}</div>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <div class="font-semibold text-slate-900">{{ $ord->title }}</div>
                                    <div class="text-xs text-slate-500">{{ $ord->progressSummary() }}</div>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <span class="inline-flex px-2.5 py-0.5 rounded text-xs font-semibold {{ $ord->overall_status === 'selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($ord->overall_status === 'dibatalkan' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-sky-50 text-sky-700 border border-sky-200') }}">
                                        {{ $ord->overallStatusLabel() }}
                                    </span>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-right whitespace-nowrap border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    @if($ord->invoice)
                                        <div class="font-bold text-slate-900 tabular-nums">{{ \App\Services\CrmService::formatRupiah($ord->invoice->total_amount) }}</div>
                                        <div class="text-xs text-slate-500">{{ $ord->invoice->invoice_number }} ({{ $ord->invoice->paymentStatusLabel() }})</div>
                                    @else
                                        <span class="text-xs text-slate-400">Belum ada invoice</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">Tidak ada data laporan yang sesuai dengan filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @include('partials.pagination', ['paginator' => $orders])
        </div>
    </div>
</div>
@endsection
