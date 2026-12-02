<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Division;
use App\Models\ItemStatus;
use App\Models\ItemStatusLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SystemSetting;
use App\Services\CrmService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $perPage = in_array((int) $request->get('per_page', 10), [10, 25, 50], true)
            ? (int) $request->get('per_page', 10)
            : 10;

        $orders = Order::with(['customer', 'category'])
            ->withCount('items')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('order_number', 'like', "%{$q}%")
                        ->orWhere('title', 'like', "%{$q}%")
                        ->orWhereHas('customer', function ($cq) use ($q) {
                            $cq->where('name', 'like', "%{$q}%")
                                ->orWhere('company_brand', 'like', "%{$q}%");
                        });
                });
            })
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('orders.index', compact('orders', 'q', 'perPage'));
    }

    public function monitoring(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $categoryId = $request->get('category_id');
        $divisionId = $request->get('division_id');
        $overallStatus = $request->get('overall_status');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $perPage = in_array((int) $request->get('per_page', 10), [10, 25, 50], true)
            ? (int) $request->get('per_page', 10)
            : 10;

        $orders = Order::with(['customer', 'category', 'items.division', 'items.status'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('order_number', 'like', "%{$q}%")
                        ->orWhere('title', 'like', "%{$q}%")
                        ->orWhereHas('customer', function ($cq) use ($q) {
                            $cq->where('name', 'like', "%{$q}%")
                                ->orWhere('company_brand', 'like', "%{$q}%");
                        });
                });
            })
            ->when($categoryId, fn ($qr) => $qr->where('category_id', $categoryId))
            ->when($overallStatus, fn ($qr) => $qr->where('overall_status', $overallStatus))
            ->when($dateFrom, fn ($qr) => $qr->whereDate('order_date', '>=', $dateFrom))
            ->when($dateTo, fn ($qr) => $qr->whereDate('order_date', '<=', $dateTo))
            ->when($divisionId, fn ($qr) => $qr->whereHas('items', fn ($iq) => $iq->where('division_id', $divisionId)))
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $categories = Category::where('is_active', true)->orderBy('id')->get();
        $divisions = Division::where('is_active', true)->orderBy('id')->get();

        return view('orders.monitoring', compact(
            'orders',
            'categories',
            'divisions',
            'q',
            'categoryId',
            'divisionId',
            'overallStatus',
            'dateFrom',
            'dateTo',
            'perPage'
        ));
    }

    public function create(Request $request)
    {
        $customers = Customer::orderBy('name')->get();
        $categories = Category::where('is_active', true)->orderBy('id')->get();
        $divisions = Division::where('is_active', true)->orderBy('id')->get();
        $selectedCustomerId = $request->get('customer_id');

        return view('orders.create', compact('customers', 'categories', 'divisions', 'selectedCustomerId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_mode' => ['required', 'in:existing,new'],
            'customer_id' => ['nullable', 'required_if:customer_mode,existing', 'exists:customers,id'],
            'new_customer.name' => ['nullable', 'required_if:customer_mode,new', 'string', 'max:150'],
            'new_customer.whatsapp_number' => ['nullable', 'required_if:customer_mode,new', 'string', 'max:30'],
            'new_customer.company_brand' => ['nullable', 'string', 'max:150'],
            'new_customer.email' => ['nullable', 'email', 'max:150'],
            'new_customer.address' => ['nullable', 'string'],
            'order_date' => ['required', 'date'],
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'target_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'order_attachments.*' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,xls,xlsx,csv,txt'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_name' => ['required', 'string', 'max:200'],
            'items.*.category_id' => ['nullable', 'exists:categories,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit' => ['required', 'string', 'max:50'],
            'items.*.division_id' => ['required', 'exists:divisions,id'],
            'items.*.target_date' => ['nullable', 'date'],
            'items.*.notes' => ['nullable', 'string'],
            'items.*.attachment' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,xls,xlsx,csv,txt'],
        ]);

        if ($validated['customer_mode'] === 'new') {
            $wa = CrmService::normalizeWhatsAppNumber($validated['new_customer']['whatsapp_number'] ?? '');
            if (strlen($wa) < 9) {
                return back()->withErrors(['new_customer.whatsapp_number' => 'Format Nomor WhatsApp tidak valid.'])->withInput();
            }
        }

        $defaultStatus = ItemStatus::where('code', 'menunggu_pengerjaan')->first()
            ?? ItemStatus::where('is_active', true)->orderBy('sort_order')->firstOrFail();

        $orderPrefix = SystemSetting::getValue('order_prefix', 'ORD');
        $orderDate = Carbon::parse($validated['order_date']);
        $user = $request->user();

        $order = DB::transaction(function () use ($validated, $request, $defaultStatus, $orderPrefix, $orderDate, $user) {
            if ($validated['customer_mode'] === 'existing') {
                $customerId = (int) $validated['customer_id'];
            } else {
                $nc = $validated['new_customer'];
                $wa = CrmService::normalizeWhatsAppNumber($nc['whatsapp_number']);
                $existing = Customer::where('whatsapp_number', $wa)->first();
                if ($existing) {
                    $customerId = $existing->id;
                } else {
                    $cust = Customer::create([
                        'name' => trim($nc['name']),
                        'company_brand' => !empty($nc['company_brand']) ? trim($nc['company_brand']) : null,
                        'whatsapp_number' => $wa,
                        'email' => !empty($nc['email']) ? trim($nc['email']) : null,
                        'address' => !empty($nc['address']) ? trim($nc['address']) : null,
                        'created_by' => $user->id,
                    ]);
                    $customerId = $cust->id;
                }
            }

            $orderNumber = CrmService::generateSequenceNumber($orderPrefix, $orderDate);

            $order = Order::create([
                'order_number' => $orderNumber,
                'order_date' => $orderDate,
                'customer_id' => $customerId,
                'category_id' => $validated['category_id'],
                'title' => trim($validated['title']),
                'target_date' => $validated['target_date'] ?? null,
                'notes' => !empty($validated['notes']) ? trim($validated['notes']) : null,
                'overall_status' => 'dalam_proses',
                'created_by' => $user->id,
            ]);

            if ($request->hasFile('order_attachments')) {
                foreach ($request->file('order_attachments') as $file) {
                    $path = $file->store('attachments', 'local');
                    Attachment::create([
                        'order_id' => $order->id,
                        'order_item_id' => null,
                        'file_name' => $file->getClientOriginalName(),
                        'storage_path' => $path,
                        'mime_type' => $file->getClientMimeType(),
                        'file_size_bytes' => $file->getSize(),
                        'uploaded_by' => $user->id,
                        'created_at' => now(),
                    ]);
                }
            }

            $divisionNotifications = [];

            foreach ($validated['items'] as $idx => $it) {
                $item = OrderItem::create([
                    'order_id' => $order->id,
                    'item_name' => trim($it['item_name']),
                    'category_id' => !empty($it['category_id']) ? $it['category_id'] : $validated['category_id'],
                    'quantity' => $it['quantity'],
                    'unit' => trim($it['unit']),
                    'division_id' => $it['division_id'],
                    'status_id' => $defaultStatus->id,
                    'target_date' => $it['target_date'] ?? null,
                    'notes' => !empty($it['notes']) ? trim($it['notes']) : null,
                ]);

                if ($request->hasFile("items.{$idx}.attachment")) {
                    $file = $request->file("items.{$idx}.attachment");
                    $path = $file->store('attachments', 'local');
                    Attachment::create([
                        'order_id' => null,
                        'order_item_id' => $item->id,
                        'file_name' => $file->getClientOriginalName(),
                        'storage_path' => $path,
                        'mime_type' => $file->getClientMimeType(),
                        'file_size_bytes' => $file->getSize(),
                        'uploaded_by' => $user->id,
                        'created_at' => now(),
                    ]);
                }

                ItemStatusLog::create([
                    'order_id' => $order->id,
                    'order_item_id' => $item->id,
                    'changed_by_user_id' => $user->id,
                    'division_id' => $item->division_id,
                    'from_status_id' => null,
                    'to_status_id' => $defaultStatus->id,
                    'note' => 'Item baru dibuat dan ditugaskan ke divisi.',
                    'created_at' => now(),
                ]);

                $divisionNotifications[$item->division_id][] = "{$item->item_name} ({$item->quantity} {$item->unit})";
            }

            foreach ($divisionNotifications as $divId => $labels) {
                CrmService::notifyDivision(
                    (int) $divId,
                    'order_assigned',
                    "Penugasan Order Baru — {$order->order_number}",
                    count($labels) . " item baru ditugaskan ke divisi Anda pada order \"{$order->title}\": " . implode(', ', $labels) . '.',
                    $order->id
                );
            }

            return $order;
        });

        return redirect()->route('orders.index')->with('success', "Order {$order->order_number} berhasil disimpan dengan " . count($validated['items']) . ' item.');
    }

    public function show(Order $order)
    {
        $order->load([
            'customer',
            'category',
            'items.division',
            'items.status',
            'items.category',
            'items.attachments',
            'attachments',
        ]);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load(['customer', 'items.division', 'items.status', 'items.category', 'attachments']);
        $customers = Customer::orderBy('name')->get();
        $categories = Category::where('is_active', true)->orderBy('id')->get();
        $divisions = Division::where('is_active', true)->orderBy('id')->get();

        return view('orders.edit', compact('order', 'customers', 'categories', 'divisions'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'order_date' => ['required', 'date'],
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'target_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['nullable', 'exists:order_items,id'],
            'items.*.item_name' => ['required', 'string', 'max:200'],
            'items.*.category_id' => ['nullable', 'exists:categories,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit' => ['required', 'string', 'max:50'],
            'items.*.division_id' => ['required', 'exists:divisions,id'],
            'items.*.target_date' => ['nullable', 'date'],
            'items.*.notes' => ['nullable', 'string'],
        ]);

        $defaultStatus = ItemStatus::where('code', 'menunggu_pengerjaan')->first()
            ?? ItemStatus::where('is_active', true)->orderBy('sort_order')->firstOrFail();

        $user = $request->user();

        DB::transaction(function () use ($validated, $order, $defaultStatus, $user) {
            $order->update([
                'customer_id' => $validated['customer_id'],
                'order_date' => $validated['order_date'],
                'category_id' => $validated['category_id'],
                'title' => trim($validated['title']),
                'target_date' => $validated['target_date'] ?? null,
                'notes' => !empty($validated['notes']) ? trim($validated['notes']) : null,
            ]);

            $keptIds = [];
            foreach ($validated['items'] as $it) {
                if (!empty($it['id'])) {
                    $existingItem = OrderItem::where('order_id', $order->id)->find($it['id']);
                    if ($existingItem) {
                        $existingItem->update([
                            'item_name' => trim($it['item_name']),
                            'category_id' => !empty($it['category_id']) ? $it['category_id'] : $validated['category_id'],
                            'quantity' => $it['quantity'],
                            'unit' => trim($it['unit']),
                            'division_id' => $it['division_id'],
                            'target_date' => $it['target_date'] ?? null,
                            'notes' => !empty($it['notes']) ? trim($it['notes']) : null,
                        ]);
                        $keptIds[] = $existingItem->id;
                        continue;
                    }
                }

                $newItem = OrderItem::create([
                    'order_id' => $order->id,
                    'item_name' => trim($it['item_name']),
                    'category_id' => !empty($it['category_id']) ? $it['category_id'] : $validated['category_id'],
                    'quantity' => $it['quantity'],
                    'unit' => trim($it['unit']),
                    'division_id' => $it['division_id'],
                    'status_id' => $defaultStatus->id,
                    'target_date' => $it['target_date'] ?? null,
                    'notes' => !empty($it['notes']) ? trim($it['notes']) : null,
                ]);
                $keptIds[] = $newItem->id;

                ItemStatusLog::create([
                    'order_id' => $order->id,
                    'order_item_id' => $newItem->id,
                    'changed_by_user_id' => $user->id,
                    'division_id' => $newItem->division_id,
                    'from_status_id' => null,
                    'to_status_id' => $defaultStatus->id,
                    'note' => 'Item baru ditambahkan saat edit order.',
                    'created_at' => now(),
                ]);
            }

            OrderItem::where('order_id', $order->id)
                ->whereNotIn('id', $keptIds)
                ->delete();

            CrmService::recalculateOrderStatus($order->id);
        });

        return redirect()->route('orders.index')->with('success', "Order {$order->order_number} berhasil diperbarui.");
    }

    public function destroy(Order $order)
    {
        if ($order->invoice()->exists()) {
            return back()->withErrors(['order' => 'Order tidak dapat dihapus karena sudah memiliki invoice.']);
        }

        $order->delete();

        return redirect()->route('orders.index')->with('success', "Order {$order->order_number} berhasil dihapus.");
    }

    public function downloadAttachment(Attachment $attachment)
    {
        if (!Storage::disk('local')->exists($attachment->storage_path)) {
            abort(404, 'File tidak ditemukan di penyimpanan.');
        }

        return Storage::disk('local')->download($attachment->storage_path, $attachment->file_name);
    }
}
