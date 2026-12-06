<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller {
    public function index(Request $request) {
        $q = trim((string) $request->get('q', ''));
        $status = trim((string) $request->get('status', 'all'));
        $perPage = in_array((int) $request->get('per_page', 10), [10, 25, 50], true)
            ? (int) $request->get('per_page', 10)
            : 10;

        $baseQuery = AppNotification::with(['order', 'orderItem'])
            ->where('recipient_user_id', $request->user()->id);

        $unreadCount = (clone $baseQuery)->where('is_read', false)->count();

        $notifications = $baseQuery
            ->when($status === 'unread', fn ($qr) => $qr->where('is_read', false))
            ->when($status === 'read', fn ($qr) => $qr->where('is_read', true))
            ->when($q !== '', function ($qr) use ($q) {
                $qr->where(function ($sub) use ($q) {
                    $sub->where('title', 'like', "%{$q}%")
                        ->orWhere('message', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('notifications.index', compact('notifications', 'unreadCount', 'q', 'status', 'perPage'));
    }

    public function markRead(Request $request, AppNotification $notification) {
        if ($notification->recipient_user_id !== $request->user()->id) {
            abort(403);
        }

        if (!$notification->is_read) {
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        if ($request->expectsJson()) {
            $unreadCount = AppNotification::where('recipient_user_id', $request->user()->id)
                ->where('is_read', false)
                ->count();

            return response()->json([
                'ok' => true,
                'unread_count' => $unreadCount,
            ]);
        }

        if ($notification->order_id && !$request->boolean('stay')) {
            return $request->user()->isDivision()
                ? redirect()->route('division-work.index')
                : redirect()->route('orders.show', $notification->order_id);
        }

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead(Request $request) {
        AppNotification::where('recipient_user_id', $request->user()->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'unread_count' => 0,
            ]);
        }

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
