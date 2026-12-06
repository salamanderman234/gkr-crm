<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Division;
use App\Models\Invoice;
use App\Models\ItemStatusLog;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class DashboardController extends Controller {
    public function index(Request $request) {
        $user = $request->user();
        $today = now()->startOfDay();

        if ($user->isDivision()) {
            $items = OrderItem::with(['status', 'order.customer', 'category'])
                ->where('division_id', $user->division_id)
                ->orderByRaw('COALESCE(target_date, "9999-12-31") asc')
                ->orderByDesc('created_at')
                ->get();

            $kpis = [
                'menunggu' => $items->filter(fn ($i) => $i->status->code === 'menunggu_pengerjaan')->count(),
                'dikerjakan' => $items->filter(fn ($i) => in_array($i->status->code, ['sedang_dikerjakan', 'sedang_produksi']))->count(),
                'tertunda' => $items->filter(fn ($i) => in_array($i->status->code, ['menunggu_bahan_baku', 'menunggu_approval']))->count(),
                'selesai' => $items->filter(fn ($i) => $i->status->is_terminal_done)->count(),
                'overdue' => $items->filter(function ($i) use ($today) {
                    $target = $i->target_date ?? $i->order->target_date;
                    return $target && $target->lt($today) && !$i->status->is_terminal_done && !$i->status->is_terminal_cancelled;
                })->count(),
            ];

            $upcomingItems = $items->filter(fn ($i) => !$i->status->is_terminal_done && !$i->status->is_terminal_cancelled)->take(8);

            $recentLogs = ItemStatusLog::with(['order', 'orderItem', 'changedByUser', 'fromStatus', 'toStatus'])
                ->where('division_id', $user->division_id)
                ->orderByDesc('created_at')
                ->limit(10)
                ->get();

            return view('dashboard', compact('user', 'kpis', 'upcomingItems', 'recentLogs'));
        }

        // Admin & Management
        $kpis = [
            'total_orders' => Order::count(),
            'in_progress' => Order::where('overall_status', 'dalam_proses')->count(),
            'completed' => Order::where('overall_status', 'selesai')->count(),
            'overdue' => Order::where('overall_status', 'dalam_proses')->whereDate('target_date', '<', $today)->count(),
            'waiting_material' => OrderItem::whereHas('status', fn ($q) => $q->where('code', 'menunggu_bahan_baku'))->count(),
            'total_customers' => Customer::count(),
            'total_invoiced' => Invoice::where('payment_status', '!=', 'cancelled')->sum('total_amount'),
            'total_paid' => Invoice::where('payment_status', '!=', 'cancelled')->sum('paid_amount'),
            'unpaid_invoices' => Invoice::whereIn('payment_status', ['draft', 'sent', 'partially_paid', 'overdue'])->count(),
        ];

        $divisionSummary = Division::with(['orderItems.status'])
            ->where('is_active', true)
            ->get()
            ->map(function ($div) {
                return [
                    'name' => $div->name,
                    'active' => $div->orderItems->filter(fn ($i) => !$i->status->is_terminal_done && !$i->status->is_terminal_cancelled)->count(),
                    'done' => $div->orderItems->filter(fn ($i) => $i->status->is_terminal_done)->count(),
                    'waiting_material' => $div->orderItems->filter(fn ($i) => $i->status->code === 'menunggu_bahan_baku')->count(),
                ];
            });

        $recentOrders = Order::with(['customer', 'category', 'items.status'])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $recentLogs = ItemStatusLog::with(['order', 'orderItem', 'changedByUser', 'division', 'fromStatus', 'toStatus'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('dashboard', compact('user', 'kpis', 'divisionSummary', 'recentOrders', 'recentLogs'));
    }
}
