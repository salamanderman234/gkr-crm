<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #1e293b; margin: 0; padding: 0; }
        .header { background-color: #064e3b; color: #ffffff; padding: 18px 20px; }
        .header table { width: 100%; border-collapse: collapse; }
        .company-name { font-size: 17px; font-weight: bold; }
        .inv-title { font-size: 20px; font-weight: bold; text-align: right; }
        .content { padding: 18px 4px; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .meta-table td { vertical-align: top; }
        .items-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .items-table th { background-color: #064e3b; color: #fff; padding: 7px 8px; text-align: left; font-size: 10px; }
        .items-table td { border-bottom: 1px solid #e2e8f0; padding: 7px 8px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .totals { width: 100%; margin-top: 16px; border-collapse: collapse; }
        .totals td { vertical-align: top; }
        .footer { margin-top: 30px; text-align: center; font-size: 9px; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
@php
    $cust = $invoice->customer_snapshot;
    $bank = $invoice->bank_info_snapshot;
    $remaining = max(0, $invoice->total_amount - $invoice->paid_amount);
@endphp

<div class="header">
    <table>
        <tr>
            <td>
                <div class="company-name">{{ $settings['company_name'] ?? 'PT Gopala Kana Rasa' }}</div>
                <div style="font-size:10px; margin-top:3px;">{{ $settings['company_address'] ?? '' }}</div>
                <div style="font-size:10px;">{{ $settings['company_phone'] ?? '' }} | {{ $settings['company_email'] ?? '' }}</div>
            </td>
            <td class="inv-title">
                INVOICE
                <div style="font-size:11px; font-weight:normal; margin-top:3px;">{{ $invoice->invoice_number }} (v{{ $invoice->version }})</div>
            </td>
        </tr>
    </table>
</div>

<div class="content">
    <table class="meta-table">
        <tr>
            <td style="width:55%;">
                <div style="font-size:9px; font-weight:bold; color:#64748b; text-transform:uppercase;">Ditagihkan Kepada:</div>
                <div style="font-size:13px; font-weight:bold; margin-top:2px;">{{ $cust['name'] ?? '-' }}</div>
                @if(!empty($cust['company_brand']))<div>{{ $cust['company_brand'] }}</div>@endif
                @if(!empty($cust['whatsapp_number']))<div>WhatsApp: {{ $cust['whatsapp_number'] }}</div>@endif
                @if(!empty($cust['address']))<div style="margin-top:3px;">{{ $cust['address'] }}</div>@endif
            </td>
            <td style="width:45%; text-align:right;">
                <div><strong>No. Order:</strong> {{ $invoice->order->order_number }}</div>
                <div><strong>Tanggal Invoice:</strong> {{ $invoice->invoice_date?->format('d M Y') }}</div>
                <div><strong>Jatuh Tempo:</strong> {{ $invoice->due_date?->format('d M Y') ?? '-' }}</div>
                <div><strong>Status Pembayaran:</strong> {{ strtoupper($invoice->paymentStatusLabel()) }}</div>
            </td>
        </tr>
    </table>

    <div style="background:#f8fafc; padding:8px 10px; border:1px solid #e2e8f0; margin-bottom:10px; font-weight:bold;">
        Referensi Order: {{ $invoice->order->title }}
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th class="text-center" style="width:28px;">No</th>
                <th>Deskripsi Item / Sample</th>
                <th class="text-right" style="width:55px;">Qty</th>
                <th style="width:60px;">Satuan</th>
                <th class="text-right" style="width:95px;">Harga Satuan</th>
                <th class="text-right" style="width:100px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $idx => $item)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $item->description }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td>{{ $item->unit }}</td>
                    <td class="text-right">{{ \App\Services\CrmService::formatRupiah($item->unit_price) }}</td>
                    <td class="text-right"><strong>{{ \App\Services\CrmService::formatRupiah($item->line_total) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td style="width:55%;">
                <div style="font-weight:bold; text-transform:uppercase; font-size:10px; margin-bottom:4px;">Informasi Pembayaran:</div>
                <div>Bank: <strong>{{ $bank['bank_name'] ?? '-' }}</strong></div>
                <div>No. Rekening: <strong>{{ $bank['account_no'] ?? '-' }}</strong></div>
                <div>Atas Nama: <strong>{{ $bank['account_name'] ?? '-' }}</strong></div>
                @if($invoice->notes)
                    <div style="margin-top:10px;">
                        <strong>Catatan:</strong><br>{{ $invoice->notes }}
                    </div>
                @endif
            </td>
            <td style="width:45%; text-align:right;">
                <div>Subtotal: <strong>{{ \App\Services\CrmService::formatRupiah($invoice->subtotal) }}</strong></div>
                @if($invoice->discount_value > 0)
                    <div>Diskon: <strong>{{ $invoice->discount_type === 'percent' ? $invoice->discount_value . '%' : \App\Services\CrmService::formatRupiah($invoice->discount_value) }}</strong></div>
                @endif
                @if($invoice->tax_percent > 0)
                    <div>PPN ({{ $invoice->tax_percent }}%): <strong>{{ \App\Services\CrmService::formatRupiah($invoice->tax_amount) }}</strong></div>
                @endif
                <div style="font-size:14px; font-weight:bold; color:#064e3b; margin-top:6px; border-top:1px solid #cbd5e1; padding-top:6px;">
                    TOTAL: {{ \App\Services\CrmService::formatRupiah($invoice->total_amount) }}
                </div>
                <div style="margin-top:4px;">Sudah Dibayar: {{ \App\Services\CrmService::formatRupiah($invoice->paid_amount) }}</div>
                <div style="font-weight:bold; color:#be123c;">Sisa Tagihan: {{ \App\Services\CrmService::formatRupiah($remaining) }}</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini diterbitkan secara resmi oleh sistem internal {{ $settings['company_name'] ?? 'PT Gopala Kana Rasa' }}.
    </div>
</div>
</body>
</html>
