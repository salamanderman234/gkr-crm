<?php

namespace App\Console\Commands;

use App\Models\AppNotification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SystemSetting;
use App\Services\CrmService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckSlaDeadlines extends Command {
    protected $signature = 'app:check-sla-deadlines';

    protected $description = 'Periksa order dan item yang mendekati atau melewati target selesai (SLA) dan kirim notifikasi internal.';

    public function handle(): int {
        $enabled = SystemSetting::getValue('sla_reminder_enabled', '1') === '1';
        if (!$enabled) {
            $this->info('Pengingat SLA dinonaktifkan di pengaturan.');
            return self::SUCCESS;
        }

        $daysThreshold = max(0, (int) SystemSetting::getValue('sla_reminder_days', '2'));
        $today = Carbon::today();
        $cutoff = $today->copy()->addDays($daysThreshold);
        $sentCount = 0;

        // 1. Check active orders with target_date <= cutoff
        $orders = Order::with('customer')
            ->where('overall_status', 'dalam_proses')
            ->whereNotNull('target_date')
            ->whereDate('target_date', '<=', $cutoff)
            ->get();

        foreach ($orders as $order) {
            $target = Carbon::parse($order->target_date)->startOfDay();
            $isOverdue = $target->lt($today);
            $eventType = $isOverdue ? 'sla_order_overdue' : 'sla_order_approaching';

            $alreadySent = AppNotification::where('event_type', $eventType)
                ->where('order_id', $order->id)
                ->whereNull('order_item_id')
                ->whereDate('created_at', $today)
                ->exists();

            if ($alreadySent) {
                continue;
            }

            $diffDays = (int) $today->diffInDays($target, false);
            $statusText = $isOverdue
                ? 'melewati target selesai ' . abs($diffDays) . ' hari'
                : ($diffDays === 0 ? 'jatuh tempo hari ini' : "mendekati target selesai (H-{$diffDays})");

            CrmService::notifyAdmins(
                $eventType,
                ($isOverdue ? 'SLA Terlambat' : 'Pengingat SLA') . " — {$order->order_number}",
                "Order {$order->order_number} ({$order->customer->name} — {$order->title}) {$statusText}.",
                $order->id
            );
            $sentCount++;
        }

        // 2. Check non-terminal order items with target_date <= cutoff
        $items = OrderItem::with(['order.customer', 'division', 'status'])
            ->whereHas('order', fn ($q) => $q->where('overall_status', 'dalam_proses'))
            ->whereHas('status', fn ($q) => $q->where('is_terminal_done', false)->where('is_terminal_cancelled', false))
            ->whereNotNull('target_date')
            ->whereDate('target_date', '<=', $cutoff)
            ->get();

        foreach ($items as $item) {
            $target = Carbon::parse($item->target_date)->startOfDay();
            $isOverdue = $target->lt($today);
            $eventType = $isOverdue ? 'sla_item_overdue' : 'sla_item_approaching';

            $alreadySent = AppNotification::where('event_type', $eventType)
                ->where('order_item_id', $item->id)
                ->whereDate('created_at', $today)
                ->exists();

            if ($alreadySent) {
                continue;
            }

            $diffDays = (int) $today->diffInDays($target, false);
            $statusText = $isOverdue
                ? 'melewati target ' . abs($diffDays) . ' hari'
                : ($diffDays === 0 ? 'jatuh tempo hari ini' : "jatuh tempo H-{$diffDays}");

            CrmService::notifyDivision(
                $item->division_id,
                $eventType,
                ($isOverdue ? 'Item Terlambat' : 'Pengingat Item') . " — {$item->order->order_number}",
                "Item \"{$item->item_name}\" ({$item->order->customer->name}) {$statusText}.",
                $item->order_id,
                $item->id
            );
            $sentCount++;
        }

        $this->info("Pemeriksaan SLA selesai. {$sentCount} batch notifikasi dikirim.");
        return self::SUCCESS;
    }
}
