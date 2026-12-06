<?php

namespace App\Http\Controllers;

use App\Models\ItemStatusLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller {
    public function index(Request $request) {
        $user = $request->user();
        $q = trim((string) $request->get('q', ''));
        $perPage = in_array((int) $request->get('per_page', 10), [10, 25, 50], true)
            ? (int) $request->get('per_page', 10)
            : 10;

        $statusLogs = ItemStatusLog::with(['order', 'orderItem', 'changedByUser', 'division', 'fromStatus', 'toStatus'])
            ->when($user->isDivision(), fn ($qr) => $qr->where('division_id', $user->division_id))
            ->when($q !== '', function ($qr) use ($q) {
                $qr->where(function ($sub) use ($q) {
                    $sub->where('note', 'like', "%{$q}%")
                        ->orWhereHas('order', fn ($oq) => $oq->where('order_number', 'like', "%{$q}%")->orWhere('title', 'like', "%{$q}%"))
                        ->orWhereHas('orderItem', fn ($iq) => $iq->where('item_name', 'like', "%{$q}%"))
                        ->orWhereHas('changedByUser', fn ($uq) => $uq->where('full_name', 'like', "%{$q}%"));
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('activity-logs.index', compact('statusLogs', 'q', 'perPage'));
    }
}
