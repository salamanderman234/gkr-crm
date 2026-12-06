<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\Order;
use App\Models\SequenceCounter;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CrmService {
    public static function normalizeWhatsAppNumber(string $input): string {
        $digits = preg_replace('/\D+/', '', $input) ?? '';
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }
        return $digits;
    }

    public static function generateSequenceNumber(string $prefix, ?Carbon $date = null): string {
        $ref = $date ?? now();
        $key = $prefix . '-' . $ref->format('Ym');

        $counter = SequenceCounter::query()->where('key', $key)->lockForUpdate()->first();
        if (!$counter) {
            $counter = SequenceCounter::create([
                'key' => $key,
                'last_value' => 1,
            ]);
        } else {
            $counter->last_value = $counter->last_value + 1;
            $counter->save();
        }

        return sprintf('%s-%04d', $key, $counter->last_value);
    }

    public static function recalculateOrderStatus(int $orderId): array {
        $order = Order::with('items.status')->findOrFail($orderId);
        $previous = $order->overall_status;
        $newStatus = 'dalam_proses';

        if ($order->items->isNotEmpty()) {
            $allCancelled = $order->items->every(fn ($item) => (bool) $item->status?->is_terminal_cancelled);
            $activeItems = $order->items->filter(fn ($item) => !($item->status?->is_terminal_cancelled));
            $allActiveDone = $activeItems->isNotEmpty()
                && $activeItems->every(fn ($item) => (bool) $item->status?->is_terminal_done);

            if ($allCancelled) {
                $newStatus = 'dibatalkan';
            } elseif ($allActiveDone) {
                $newStatus = 'selesai';
            } else {
                $newStatus = 'dalam_proses';
            }
        }

        if ($newStatus !== $previous) {
            $order->overall_status = $newStatus;
            $order->save();
        }

        return ['previous' => $previous, 'new' => $newStatus];
    }

    public static function notifyAdmins(
        string $eventType,
        string $title,
        string $message,
        ?int $orderId = null,
        ?int $orderItemId = null,
        ?int $excludeUserId = null
    ): void {
        $actorId = $excludeUserId ?? auth()->id();

        $admins = User::query()
            ->where('is_active', true)
            ->when($actorId, fn ($q) => $q->where('id', '!=', $actorId))
            ->whereHas('role', fn ($q) => $q->where('code', 'admin'))
            ->pluck('id');

        foreach ($admins as $adminId) {
            AppNotification::create([
                'recipient_user_id' => $adminId,
                'event_type' => $eventType,
                'title' => $title,
                'message' => $message,
                'order_id' => $orderId,
                'order_item_id' => $orderItemId,
                'is_read' => false,
                'created_at' => now(),
            ]);
        }
    }

    public static function notifyDivision(
        int $divisionId,
        string $eventType,
        string $title,
        string $message,
        ?int $orderId = null,
        ?int $orderItemId = null,
        ?int $excludeUserId = null
    ): void {
        $actorId = $excludeUserId ?? auth()->id();

        $users = User::query()
            ->where('is_active', true)
            ->where('division_id', $divisionId)
            ->when($actorId, fn ($q) => $q->where('id', '!=', $actorId))
            ->whereHas('role', fn ($q) => $q->where('code', 'division'))
            ->pluck('id');

        foreach ($users as $uid) {
            AppNotification::create([
                'recipient_user_id' => $uid,
                'event_type' => $eventType,
                'title' => $title,
                'message' => $message,
                'order_id' => $orderId,
                'order_item_id' => $orderItemId,
                'is_read' => false,
                'created_at' => now(),
            ]);
        }
    }

    public static function renderTemplate(string $body, array $variables): string {
        $result = $body;
        foreach ($variables as $key => $val) {
            $result = str_replace('[' . $key . ']', (string) $val, $result);
        }
        return $result;
    }

    public static function buildWhatsAppUrl(string $whatsappNumber, string $message): string {
        $clean = self::normalizeWhatsAppNumber($whatsappNumber);
        return 'https://wa.me/' . $clean . '?text=' . rawurlencode($message);
    }

    public static function formatRupiah(float|int|null $amount): string {
        return 'Rp ' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}
