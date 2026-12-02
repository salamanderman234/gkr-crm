<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\ItemStatus;
use App\Models\ItemStatusLog;
use App\Models\OrderItem;
use App\Services\CrmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DivisionWorkController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $group = trim((string) $request->get('group', 'all'));
        $q = trim((string) $request->get('q', ''));
        $divisionFilter = $request->get('division_id');
        $perPage = in_array((int) $request->get('per_page', 10), [10, 25, 50], true)
            ? (int) $request->get('per_page', 10)
            : 10;

        $query = OrderItem::with(['division', 'status', 'category', 'order.customer'])
            ->when($user->isDivision(), fn ($qr) => $qr->where('division_id', $user->division_id))
            ->when(!$user->isDivision() && $divisionFilter, fn ($qr) => $qr->where('division_id', $divisionFilter))
            ->when($q !== '', function ($qr) use ($q) {
                $qr->where(function ($sub) use ($q) {
                    $sub->where('item_name', 'like', "%{$q}%")
                        ->orWhereHas('order', fn ($oq) => $oq->where('order_number', 'like', "%{$q}%")->orWhere('title', 'like', "%{$q}%"))
                        ->orWhereHas('order.customer', fn ($cq) => $cq->where('name', 'like', "%{$q}%")->orWhere('company_brand', 'like', "%{$q}%"));
                });
            });

        if ($group === 'baru') {
            $query->whereHas('status', fn ($s) => $s->where('code', 'menunggu_pengerjaan'));
        } elseif ($group === 'dikerjakan') {
            $query->whereHas('status', fn ($s) => $s->whereIn('code', ['sedang_dikerjakan', 'sedang_produksi']));
        } elseif ($group === 'tertunda') {
            $query->whereHas('status', fn ($s) => $s->whereIn('code', ['menunggu_bahan_baku', 'menunggu_approval']));
        } elseif ($group === 'selesai') {
            $query->whereHas('status', fn ($s) => $s->where('is_terminal_done', true));
        } elseif ($group === 'dibatalkan') {
            $query->whereHas('status', fn ($s) => $s->where('is_terminal_cancelled', true));
        }

        $items = $query->orderByRaw('COALESCE(target_date, "9999-12-31") asc')
            ->orderByDesc('updated_at')
            ->paginate($perPage)
            ->withQueryString();

        $divisions = Division::where('is_active', true)->orderBy('id')->get();

        return view('division-work.index', compact('items', 'divisions', 'group', 'q', 'divisionFilter', 'perPage'));
    }

    public function show(Request $request, OrderItem $orderItem)
    {
        $user = $request->user();
        if ($user->isDivision() && $orderItem->division_id !== $user->division_id) {
            abort(403, 'Akses ditolak. Anda hanya dapat melihat item milik divisi Anda sendiri.');
        }

        $orderItem->load([
            'order.customer',
            'order.category',
            'division',
            'status',
            'category',
            'attachments',
            'statusLogs.changedByUser',
            'statusLogs.fromStatus',
            'statusLogs.toStatus',
        ]);

        return view('division-work.show', compact('orderItem'));
    }

    public function edit(Request $request, OrderItem $orderItem)
    {
        $user = $request->user();
        if ($user->isDivision() && $orderItem->division_id !== $user->division_id) {
            abort(403, 'Akses ditolak. Anda hanya dapat memperbarui status item milik divisi Anda sendiri.');
        }

        $orderItem->load(['order.customer', 'division', 'status']);
        $statuses = ItemStatus::where('is_active', true)->orderBy('sort_order')->get();

        return view('division-work.edit', compact('orderItem', 'statuses'));
    }

    public function updateStatus(Request $request, OrderItem $orderItem)
    {
        $user = $request->user();
        if ($user->isDivision() && $orderItem->division_id !== $user->division_id) {
            abort(403, 'Akses ditolak. Anda hanya dapat memperbarui status item milik divisi Anda sendiri.');
        }

        $validated = $request->validate([
            'status_id' => ['required', 'exists:item_statuses,id'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $targetStatus = ItemStatus::where('id', $validated['status_id'])->where('is_active', true)->firstOrFail();
        $orderItem->load(['order.customer', 'division', 'status']);

        $newOverallStatus = DB::transaction(function () use ($orderItem, $targetStatus, $validated, $user) {
            $fromStatusId = $orderItem->status_id;
            $fromStatusName = $orderItem->status->name;

            $orderItem->update(['status_id' => $targetStatus->id]);

            ItemStatusLog::create([
                'order_id' => $orderItem->order_id,
                'order_item_id' => $orderItem->id,
                'changed_by_user_id' => $user->id,
                'division_id' => $orderItem->division_id,
                'from_status_id' => $fromStatusId,
                'to_status_id' => $targetStatus->id,
                'note' => !empty($validated['note']) ? trim($validated['note']) : null,
                'created_at' => now(),
            ]);

            $rollup = CrmService::recalculateOrderStatus($orderItem->order_id);
            $noteSuffix = !empty($validated['note']) ? ' Catatan: ' . trim($validated['note']) : '';

            if ($targetStatus->is_terminal_done) {
                CrmService::notifyAdmins(
                    'item_completed',
                    "Item Selesai — {$orderItem->order->order_number}",
                    "{$orderItem->division->name} ({$user->full_name}) telah menyelesaikan item \"{$orderItem->item_name}\".{$noteSuffix}",
                    $orderItem->order_id,
                    $orderItem->id
                );
            } else {
                CrmService::notifyAdmins(
                    'item_status_changed',
                    "Update Status Item — {$orderItem->order->order_number}",
                    "{$orderItem->division->name} ({$user->full_name}) mengubah status \"{$orderItem->item_name}\" dari {$fromStatusName} menjadi {$targetStatus->name}.{$noteSuffix}",
                    $orderItem->order_id,
                    $orderItem->id
                );
            }

            if ($rollup['new'] === 'selesai' && $rollup['previous'] !== 'selesai') {
                CrmService::notifyAdmins(
                    'order_completed',
                    "Order Selesai — {$orderItem->order->order_number}",
                    "Seluruh item pada order {$orderItem->order->order_number} ({$orderItem->order->customer->name} — {$orderItem->order->title}) telah selesai dikerjakan.",
                    $orderItem->order_id
                );
            }

            return $rollup['new'];
        });

        return redirect()->route('division-work.index')->with(
            'success',
            "Status item \"{$orderItem->item_name}\" diperbarui menjadi {$targetStatus->name}. Status Order: " . ucfirst(str_replace('_', ' ', $newOverallStatus)) . '.'
        );
    }
}
