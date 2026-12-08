<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Division;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SystemSetting;
use App\Services\CrmService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;

class ReportController extends Controller {
    private function buildFilteredOrdersQuery(Request $request) {
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $categoryId = $request->get('category_id');
        $divisionId = $request->get('division_id');
        $overallStatus = trim((string) $request->get('overall_status', ''));
        $customerId = $request->get('customer_id');

        return Order::with(['customer', 'category', 'items.division', 'items.status', 'invoice'])
            ->when($dateFrom, fn ($q) => $q->whereDate('order_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('order_date', '<=', $dateTo))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($customerId, fn ($q) => $q->where('customer_id', $customerId))
            ->when($overallStatus !== '', fn ($q) => $q->where('overall_status', $overallStatus))
            ->when($divisionId, fn ($q) => $q->whereHas('items', fn ($iq) => $iq->where('division_id', $divisionId)))
            ->orderByDesc('order_date')
            ->orderByDesc('id');
    }

    private function buildDivisionAnalytics(Request $request) {
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $categoryId = $request->get('category_id');
        $customerId = $request->get('customer_id');
        $today = now()->startOfDay();

        $divisions = Division::where('is_active', true)->orderBy('id')->get();

        return $divisions->map(function ($div) use ($dateFrom, $dateTo, $categoryId, $customerId, $today) {
            $items = OrderItem::with(['status', 'order'])
                ->where('division_id', $div->id)
                ->whereHas('order', function ($oq) use ($dateFrom, $dateTo, $categoryId, $customerId) {
                    $oq->when($dateFrom, fn ($q) => $q->whereDate('order_date', '>=', $dateFrom))
                        ->when($dateTo, fn ($q) => $q->whereDate('order_date', '<=', $dateTo))
                        ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
                        ->when($customerId, fn ($q) => $q->where('customer_id', $customerId));
                })
                ->get();

            $activeItems = $items->filter(fn ($it) => !$it->status->is_terminal_done && !$it->status->is_terminal_cancelled);
            $completedItems = $items->filter(fn ($it) => $it->status->is_terminal_done);
            $overdueItems = $activeItems->filter(fn ($it) => $it->target_date && $it->target_date->lt($today));
            $waitingMaterialItems = $activeItems->filter(fn ($it) => $it->status->code === 'menunggu_bahan_baku');

            return [
                'division' => $div->name,
                'total' => $items->count(),
                'active' => $activeItems->count(),
                'completed' => $completedItems->count(),
                'overdue' => $overdueItems->count(),
                'waiting_material' => $waitingMaterialItems->count(),
            ];
        });
    }

    public function index(Request $request) {
        $perPage = in_array((int) $request->get('per_page', 10), [10, 25, 50], true)
            ? (int) $request->get('per_page', 10)
            : 10;

        $baseQuery = $this->buildFilteredOrdersQuery($request);
        $allFiltered = (clone $baseQuery)->get();
        $today = now()->startOfDay();

        $summary = [
            'total_orders' => $allFiltered->count(),
            'completed_orders' => $allFiltered->where('overall_status', 'selesai')->count(),
            'in_progress_orders' => $allFiltered->where('overall_status', 'dalam_proses')->count(),
            'cancelled_orders' => $allFiltered->where('overall_status', 'dibatalkan')->count(),
            'overdue_orders' => $allFiltered->filter(fn ($o) => $o->overall_status === 'dalam_proses' && $o->target_date && $o->target_date->lt($today))->count(),
            'total_invoiced' => $allFiltered->sum(fn ($o) => (float) ($o->invoice?->total_amount ?? 0)),
            'total_paid' => $allFiltered->sum(fn ($o) => (float) ($o->invoice?->paid_amount ?? 0)),
        ];

        $orders = $baseQuery->paginate($perPage)->withQueryString();
        $divisionStats = $this->buildDivisionAnalytics($request);

        $categories = Category::where('is_active', true)->orderBy('id')->get();
        $divisions = Division::where('is_active', true)->orderBy('id')->get();
        $customers = Customer::orderBy('name')->get();

        return view('reports.index', compact(
            'orders',
            'summary',
            'divisionStats',
            'categories',
            'divisions',
            'customers',
            'perPage'
        ));
    }

    public function exportExcel(Request $request) {
        $orders = $this->buildFilteredOrdersQuery($request)->get();
        $divisionStats = $this->buildDivisionAnalytics($request);
        $filename = 'Laporan_Operasional_GKR_' . now()->format('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($orders, $divisionStats) {
            $writer = new Writer();
            $writer->openToFile('php://output');

            $writer->addRow(Row::fromValues([
                'Nomor Order',
                'Tanggal Order',
                'Pelanggan',
                'Brand',
                'Judul Order',
                'Kategori',
                'Jumlah Item',
                'Progress',
                'Target Selesai',
                'Status Order',
                'Nomor Invoice',
                'Total Tagihan (Rp)',
                'Sudah Dibayar (Rp)',
                'Status Bayar',
            ]));

            foreach ($orders as $ord) {
                $writer->addRow(Row::fromValues([
                    $ord->order_number,
                    $ord->order_date?->format('Y-m-d') ?? '-',
                    $ord->customer->name,
                    $ord->customer->company_brand ?? '-',
                    $ord->title,
                    $ord->category?->name ?? '-',
                    $ord->items->count(),
                    $ord->progressSummary(),
                    $ord->target_date?->format('Y-m-d') ?? '-',
                    $ord->overallStatusLabel(),
                    $ord->invoice?->invoice_number ?? '-',
                    (float) ($ord->invoice?->total_amount ?? 0),
                    (float) ($ord->invoice?->paid_amount ?? 0),
                    $ord->invoice?->paymentStatusLabel() ?? '-',
                ]));
            }

            $writer->addRow(Row::fromValues([]));
            $writer->addRow(Row::fromValues(['REKAP BEBAN KERJA & BOTTLENECK DIVISI']));
            $writer->addRow(Row::fromValues([
                'Divisi',
                'Total Item',
                'Aktif',
                'Selesai',
                'Terlambat (Overdue)',
                'Menunggu Bahan Baku',
            ]));

            foreach ($divisionStats as $ds) {
                $writer->addRow(Row::fromValues([
                    $ds['division'],
                    $ds['total'],
                    $ds['active'],
                    $ds['completed'],
                    $ds['overdue'],
                    $ds['waiting_material'],
                ]));
            }

            $writer->close();
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function exportPdf(Request $request) {
        $orders = $this->buildFilteredOrdersQuery($request)->get();
        $divisionStats = $this->buildDivisionAnalytics($request);
        $settings = SystemSetting::getMap();
        $today = now()->startOfDay();

        $summary = [
            'total_orders' => $orders->count(),
            'completed_orders' => $orders->where('overall_status', 'selesai')->count(),
            'in_progress_orders' => $orders->where('overall_status', 'dalam_proses')->count(),
            'cancelled_orders' => $orders->where('overall_status', 'dibatalkan')->count(),
            'overdue_orders' => $orders->filter(fn ($o) => $o->overall_status === 'dalam_proses' && $o->target_date && $o->target_date->lt($today))->count(),
            'total_invoiced' => $orders->sum(fn ($o) => (float) ($o->invoice?->total_amount ?? 0)),
            'total_paid' => $orders->sum(fn ($o) => (float) ($o->invoice?->paid_amount ?? 0)),
        ];

        $pdf = Pdf::loadView('reports.pdf', compact('orders', 'divisionStats', 'summary', 'settings'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Operasional_GKR_' . now()->format('Ymd_His') . '.pdf');
    }
}
