@extends('layouts.app')

@section('title', $invoice->invoice_number . ' — Invoice')

@section('content')
@php
    $cust = $invoice->customer_snapshot;
    $bank = $invoice->bank_info_snapshot;
    $remaining = max(0, $invoice->total_amount - $invoice->paid_amount);
@endphp

<div class="space-y-4">
    <!-- Top Action Bar (no-print) -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 no-print">
        <div class="flex flex-wrap items-center gap-2.5">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800 tabular-nums">{{ $invoice->invoice_number }}</h1>
            <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">v{{ $invoice->version }}</span>
            <span class="px-2.5 py-0.5 rounded text-xs font-semibold {{ $invoice->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($invoice->payment_status === 'partially_paid' ? 'bg-amber-50 text-amber-800 border border-amber-200' : ($invoice->payment_status === 'overdue' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-slate-100 text-slate-700 border border-slate-200')) }}">
                {{ $invoice->paymentStatusLabel() }}
            </span>
        </div>

        <div class="flex flex-wrap gap-2">
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 shadow-sm transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak (Print)</span>
            </button>
            <a href="{{ route('invoices.pdf', $invoice) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold shadow-sm transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Download PDF</span>
            </a>
            @if(auth()->user()->isAdmin())
                @php
                    $invTpl = $templates->firstWhere('code', 'invoice_send') ?? $templates->first();
                    $waMsg = $invTpl ? \App\Services\CrmService::renderTemplate($invTpl->body, [
                        'Nama Pelanggan' => $cust['name'] ?? $invoice->order->customer->name,
                        'Nomor Invoice' => $invoice->invoice_number,
                        'Nomor Order' => $invoice->order->order_number,
                        'Nama Order' => $invoice->order->title,
                        'Total Tagihan' => \App\Services\CrmService::formatRupiah($invoice->total_amount),
                        'Status' => $invoice->paymentStatusLabel(),
                    ]) : '';
                @endphp
                <a href="{{ \App\Services\CrmService::buildWhatsAppUrl($cust['whatsapp_number'] ?? $invoice->order->customer->whatsapp_number, $waMsg) }}"
                   target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <span>Kirim via WhatsApp</span>
                </a>
                <a href="{{ route('invoices.edit', $invoice) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>Revisi Invoice</span>
                </a>
            @endif
            <a href="{{ route('invoices.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Printable Invoice Preview -->
        <div class="lg:col-span-2 bg-white rounded-md border border-slate-200 shadow-sm overflow-hidden">
            <div class="bg-emerald-900 text-white p-6 flex flex-wrap justify-between items-start gap-4">
                <div>
                    <h2 class="text-xl font-bold">{{ $settings['company_name'] ?? 'PT Gopala Kana Rasa' }}</h2>
                    <p class="text-xs text-emerald-200 mt-1">{{ $settings['company_address'] ?? '' }}</p>
                    <p class="text-xs text-emerald-200">{{ $settings['company_phone'] ?? '' }} • {{ $settings['company_email'] ?? '' }}</p>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold tracking-wider">INVOICE</div>
                    <div class="text-xs text-emerald-200 tabular-nums">{{ $invoice->invoice_number }} (v{{ $invoice->version }})</div>
                </div>
            </div>

            <div class="p-4 sm:p-6 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <div class="font-bold uppercase text-slate-400 mb-1">Ditagihkan Kepada:</div>
                        <div class="font-bold text-sm text-slate-900">{{ $cust['name'] ?? '-' }}</div>
                        @if(!empty($cust['company_brand']))<div class="text-slate-700 font-medium">{{ $cust['company_brand'] }}</div>@endif
                        @if(!empty($cust['whatsapp_number']))<div class="text-slate-500">WA: {{ $cust['whatsapp_number'] }}</div>@endif
                        @if(!empty($cust['address']))<div class="text-slate-500 mt-1">{{ $cust['address'] }}</div>@endif
                    </div>
                    <div class="sm:text-right space-y-1">
                        <div><span class="text-slate-400">No. Order:</span> <a href="{{ route('orders.show', $invoice->order) }}" class="font-bold text-emerald-800 hover:underline">{{ $invoice->order->order_number }}</a></div>
                        <div><span class="text-slate-400">Tanggal Invoice:</span> <span class="font-semibold">{{ $invoice->invoice_date?->format('d M Y') }}</span></div>
                        <div><span class="text-slate-400">Jatuh Tempo:</span> <span class="font-semibold">{{ $invoice->due_date?->format('d M Y') ?? '-' }}</span></div>
                        <div><span class="text-slate-400">Status Bayar:</span> <span class="font-bold uppercase">{{ $invoice->paymentStatusLabel() }}</span></div>
                    </div>
                </div>

                <div class="text-xs font-semibold text-slate-700 bg-slate-50 px-3 py-2 rounded border border-slate-200">
                    Proyek / Order: {{ $invoice->order->title }}
                </div>

                <div class="overflow-x-auto border border-slate-200 rounded">
                    <table class="w-full text-xs border-separate border-spacing-0">
                        <thead class="bg-emerald-900 text-white">
                            <tr>
                                <th class="px-3 py-2.5 text-center w-10 border-r border-emerald-800">No</th>
                                <th class="px-3 py-2.5 text-left border-r border-emerald-800">Deskripsi Item / Sample</th>
                                <th class="px-3 py-2.5 text-right border-r border-emerald-800">Qty</th>
                                <th class="px-3 py-2.5 text-left border-r border-emerald-800">Satuan</th>
                                <th class="px-3 py-2.5 text-right border-r border-emerald-800">Harga Satuan</th>
                                <th class="px-3 py-2.5 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->items as $idx => $item)
                                <tr class="odd:bg-white even:bg-slate-50/40">
                                    <td class="px-3 py-2.5 text-center border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $idx + 1 }}</td>
                                    <td class="px-3 py-2.5 font-medium text-slate-900 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $item->description }}</td>
                                    <td class="px-3 py-2.5 text-right tabular-nums border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $item->quantity }}</td>
                                    <td class="px-3 py-2.5 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $item->unit }}</td>
                                    <td class="px-3 py-2.5 text-right tabular-nums border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ \App\Services\CrmService::formatRupiah($item->unit_price) }}</td>
                                    <td class="px-3 py-2.5 text-right font-semibold tabular-nums border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ \App\Services\CrmService::formatRupiah($item->line_total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-slate-200 text-xs">
                    <div>
                        <div class="font-bold uppercase text-slate-500 mb-1">Informasi Pembayaran:</div>
                        <div>Bank: <strong>{{ $bank['bank_name'] ?? '-' }}</strong></div>
                        <div>No. Rekening: <strong class="tabular-nums">{{ $bank['account_no'] ?? '-' }}</strong></div>
                        <div>Atas Nama: <strong>{{ $bank['account_name'] ?? '-' }}</strong></div>
                        @if($invoice->notes)
                            <div class="mt-3 text-slate-600">
                                <span class="font-bold block">Catatan:</span>
                                {{ $invoice->notes }}
                            </div>
                        @endif
                    </div>
                    <div class="space-y-1.5 sm:text-right">
                        <div class="flex justify-between sm:justify-end gap-6"><span class="text-slate-500">Subtotal:</span> <span class="tabular-nums font-medium">{{ \App\Services\CrmService::formatRupiah($invoice->subtotal) }}</span></div>
                        @if($invoice->discount_value > 0)
                            <div class="flex justify-between sm:justify-end gap-6"><span class="text-slate-500">Diskon:</span> <span class="tabular-nums">{{ $invoice->discount_type === 'percent' ? $invoice->discount_value . '%' : \App\Services\CrmService::formatRupiah($invoice->discount_value) }}</span></div>
                        @endif
                        @if($invoice->tax_percent > 0)
                            <div class="flex justify-between sm:justify-end gap-6"><span class="text-slate-500">PPN ({{ $invoice->tax_percent }}%):</span> <span class="tabular-nums">{{ \App\Services\CrmService::formatRupiah($invoice->tax_amount) }}</span></div>
                        @endif
                        <div class="flex justify-between sm:justify-end gap-6 pt-2 border-t border-slate-200 text-base font-bold text-slate-900">
                            <span>TOTAL:</span>
                            <span class="text-emerald-800 tabular-nums">{{ \App\Services\CrmService::formatRupiah($invoice->total_amount) }}</span>
                        </div>
                        <div class="flex justify-between sm:justify-end gap-6 text-emerald-700 font-semibold">
                            <span>Sudah Dibayar:</span>
                            <span class="tabular-nums">{{ \App\Services\CrmService::formatRupiah($invoice->paid_amount) }}</span>
                        </div>
                        <div class="flex justify-between sm:justify-end gap-6 font-bold text-rose-700">
                            <span>Sisa Tagihan:</span>
                            <span class="tabular-nums">{{ \App\Services\CrmService::formatRupiah($remaining) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Payment Management & Revision History (no-print) -->
        <div class="space-y-4 no-print">
            @if(auth()->user()->isAdmin())
                <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-5 space-y-4">
                    <h3 class="font-semibold text-slate-900 text-sm">Status Pembayaran (Terpisah dari Order)</h3>
                    <form method="POST" action="{{ route('invoices.payment-status', $invoice) }}" class="flex gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="payment_status" class="flex-1 rounded border border-slate-300 px-3 py-1.5 text-xs">
                            @foreach(['draft' => 'Draft', 'sent' => 'Sent', 'partially_paid' => 'Partially Paid', 'paid' => 'Paid', 'overdue' => 'Overdue', 'cancelled' => 'Cancelled'] as $k => $v)
                                <option value="{{ $k }}" {{ $invoice->payment_status === $k ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-3.5 py-1.5 rounded bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold">Simpan</button>
                    </form>

                    <div class="pt-3 border-t border-slate-100">
                        <h4 class="font-semibold text-xs text-slate-700 mb-2">Catat Pembayaran Masuk</h4>
                        <form method="POST" action="{{ route('invoices.payments.store', $invoice) }}" class="space-y-2.5 text-xs">
                            @csrf
                            <input type="number" step="1" min="1" name="amount" value="{{ $remaining > 0 ? $remaining : '' }}" required placeholder="Nominal pembayaran (Rp)" class="w-full rounded border border-slate-300 px-3 py-2">
                            <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required class="w-full rounded border border-slate-300 px-3 py-2">
                            <input type="text" name="payment_method" placeholder="Metode (Transfer BCA, Tunai...)" class="w-full rounded border border-slate-300 px-3 py-2">
                            <input type="text" name="reference_no" placeholder="No. Referensi / Bukti transfer" class="w-full rounded border border-slate-300 px-3 py-2">
                            <input type="text" name="note" placeholder="Catatan (mis. DP 50%, Pelunasan)" class="w-full rounded border border-slate-300 px-3 py-2">
                            <button type="submit" class="w-full py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold">Catat Pembayaran</button>
                        </form>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-5">
                <h3 class="font-semibold text-slate-900 text-sm mb-3">Riwayat Pembayaran</h3>
                <div class="divide-y divide-slate-100 text-xs">
                    @forelse($invoice->payments as $pay)
                        <div class="py-2.5">
                            <div class="flex justify-between font-semibold">
                                <span class="text-emerald-800 tabular-nums">{{ \App\Services\CrmService::formatRupiah($pay->amount) }}</span>
                                <span class="text-slate-400">{{ $pay->payment_date?->format('d M Y') }}</span>
                            </div>
                            <div class="text-slate-600 mt-0.5">{{ $pay->payment_method ?? 'Transfer' }} {{ $pay->reference_no ? '• ' . $pay->reference_no : '' }}</div>
                            @if($pay->note)<div class="text-slate-500 italic">{{ $pay->note }}</div>@endif
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada pembayaran tercatat.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-5">
                <h3 class="font-semibold text-slate-900 text-sm mb-3">Riwayat Revisi Invoice</h3>
                <div class="divide-y divide-slate-100 text-xs">
                    @foreach($invoice->revisions as $rev)
                        <div class="py-2.5">
                            <div class="flex justify-between font-semibold">
                                <span>Versi v{{ $rev->version }}</span>
                                <span class="text-slate-400">{{ $rev->created_at?->format('d M Y H:i') }}</span>
                            </div>
                            <p class="text-slate-600 mt-0.5">{{ $rev->change_reason }}</p>
                            <p class="text-[11px] text-slate-400">Oleh {{ $rev->revisedBy->full_name }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@if(request()->boolean('print'))
    @push('scripts')
    <script>
        window.addEventListener('load', () => window.print());
    </script>
    @endpush
@endif
@endsection
