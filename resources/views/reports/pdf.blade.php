<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Operasional — {{ $settings['company_name'] ?? 'PT Gopala Kana Rasa' }}</title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 10px; color: #1e293b; margin: 0; padding: 0; }
        h1 { font-size: 15px; margin: 0 0 2px 0; color: #064e3b; }
        h2 { font-size: 11px; margin: 14px 0 6px 0; color: #064e3b; }
        .meta { font-size: 9px; color: #64748b; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 6px; text-align: left; }
        th { background-color: #f1f5f9; font-weight: bold; text-transform: uppercase; font-size: 9px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary-grid td { background: #f8fafc; font-weight: bold; }
    </style>
</head>
<body>
    <h1>{{ $settings['company_name'] ?? 'PT Gopala Kana Rasa' }} - Laporan Operasional</h1>
    <div class="meta">Dicetak pada {{ now()->format('d M Y H:i') }}</div>

    <table class="summary-grid">
        <tr>
            <td>Total Order: {{ $summary['total_orders'] }}</td>
            <td>Selesai: {{ $summary['completed_orders'] }}</td>
            <td>Dalam Proses: {{ $summary['in_progress_orders'] }}</td>
            <td>Overdue: {{ $summary['overdue_orders'] }}</td>
            <td>Total Tagihan: {{ \App\Services\CrmService::formatRupiah($summary['total_invoiced']) }}</td>
            <td>Sudah Dibayar: {{ \App\Services\CrmService::formatRupiah($summary['total_paid']) }}</td>
        </tr>
    </table>

    <h2>Beban Kerja &amp; Bottleneck Divisi</h2>
    <table>
        <thead>
            <tr>
                <th>Divisi</th>
                <th class="text-center">Total Item</th>
                <th class="text-center">Aktif</th>
                <th class="text-center">Selesai</th>
                <th class="text-center">Terlambat</th>
                <th class="text-center">Menunggu Bahan Baku</th>
            </tr>
        </thead>
        <tbody>
            @foreach($divisionStats as $ds)
                <tr>
                    <td>{{ $ds['division'] }}</td>
                    <td class="text-center">{{ $ds['total'] }}</td>
                    <td class="text-center">{{ $ds['active'] }}</td>
                    <td class="text-center">{{ $ds['completed'] }}</td>
                    <td class="text-center">{{ $ds['overdue'] }}</td>
                    <td class="text-center">{{ $ds['waiting_material'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Rekap Order</h2>
    <table>
        <thead>
            <tr>
                <th>No. Order</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Judul Order</th>
                <th>Progres</th>
                <th>Status</th>
                <th>Invoice</th>
                <th class="text-right">Total Tagihan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $ord)
                <tr>
                    <td>{{ $ord->order_number }}</td>
                    <td>{{ $ord->order_date?->format('d M Y') }}</td>
                    <td>{{ $ord->customer->name }}</td>
                    <td>{{ $ord->title }}</td>
                    <td>{{ $ord->progressSummary() }}</td>
                    <td>{{ $ord->overallStatusLabel() }}</td>
                    <td>{{ $ord->invoice?->invoice_number ?? '-' }}</td>
                    <td class="text-right">{{ $ord->invoice ? \App\Services\CrmService::formatRupiah($ord->invoice->total_amount) : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
