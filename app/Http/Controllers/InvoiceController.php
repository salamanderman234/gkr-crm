<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecordInvoicePaymentRequest;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoicePaymentStatusRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\InvoicePayment;
use App\Models\InvoiceRevision;
use App\Models\MessageTemplate;
use App\Models\Order;
use App\Models\SystemSetting;
use App\Services\CrmService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller {
    public function index(Request $request) {
        $q = trim((string) $request->get('q', ''));
        $paymentStatus = trim((string) $request->get('payment_status', ''));
        $perPage = in_array((int) $request->get('per_page', 10), [10, 25, 50], true)
            ? (int) $request->get('per_page', 10)
            : 10;

        $invoices = Invoice::with(['order.customer'])
            ->withCount(['items', 'revisions', 'payments'])
            ->when($q !== '', function ($qr) use ($q) {
                $qr->where(function ($sub) use ($q) {
                    $sub->where('invoice_number', 'like', "%{$q}%")
                        ->orWhereHas('order', function ($oq) use ($q) {
                            $oq->where('order_number', 'like', "%{$q}%")
                                ->orWhere('title', 'like', "%{$q}%")
                                ->orWhereHas('customer', fn ($cq) => $cq->where('name', 'like', "%{$q}%")->orWhere('company_brand', 'like', "%{$q}%"));
                        });
                });
            })
            ->when($paymentStatus !== '', fn ($qr) => $qr->where('payment_status', $paymentStatus))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $uninvoicedOrders = Order::with(['customer', 'items'])
            ->whereDoesntHave('invoice')
            ->where('overall_status', '!=', 'dibatalkan')
            ->orderByDesc('order_date')
            ->get();

        $invTemplate = MessageTemplate::where('code', 'invoice_send')->first()
            ?? MessageTemplate::where('is_active', true)->orderBy('id')->first();

        return view('invoices.index', compact('invoices', 'uninvoicedOrders', 'invTemplate', 'q', 'paymentStatus', 'perPage'));
    }

    public function create(Request $request) {
        $orderId = $request->get('order_id');
        if (!$orderId) {
            return redirect()->route('invoices.index')
                ->withErrors(['order_id' => 'Pilih order terlebih dahulu untuk membuat invoice.']);
        }

        $order = Order::with(['customer', 'items', 'invoice'])->findOrFail($orderId);

        if ($order->invoice) {
            return redirect()->route('invoices.show', $order->invoice)
                ->with('info', "Order {$order->order_number} sudah memiliki invoice utama ({$order->invoice->invoice_number}).");
        }

        if ($order->overall_status === 'dibatalkan') {
            return redirect()->route('orders.show', $order)
                ->withErrors(['order_id' => "Order {$order->order_number} sudah dibatalkan dan tidak dapat dibuatkan invoice."]);
        }

        $defaultTax = (float) SystemSetting::getValue('default_tax_percent', '11');

        return view('invoices.create', compact('order', 'defaultTax'));
    }

    public function store(StoreInvoiceRequest $request) {
        $validated = $request->validated();

        $order = Order::with(['customer', 'invoice'])->findOrFail($validated['order_id']);
        if ($order->invoice) {
            return redirect()->route('invoices.show', $order->invoice)
                ->withErrors(['order_id' => "Order {$order->order_number} sudah memiliki invoice utama."]);
        }

        if ($order->overall_status === 'dibatalkan') {
            return redirect()->route('orders.show', $order)
                ->withErrors(['order_id' => "Order {$order->order_number} sudah dibatalkan dan tidak dapat dibuatkan invoice."]);
        }

        $settings = SystemSetting::getMap();
        $prefix = $settings['invoice_prefix'] ?? 'INV';
        $invoiceDate = Carbon::parse($validated['invoice_date']);
        $user = $request->user();

        $invoice = DB::transaction(function () use ($validated, $order, $settings, $prefix, $invoiceDate, $user) {
            $invoiceNumber = CrmService::generateSequenceNumber($prefix, $invoiceDate);

            $lineItems = [];
            $subtotal = 0;
            foreach ($validated['items'] as $idx => $it) {
                $qty = (float) $it['quantity'];
                $price = (float) $it['unit_price'];
                $lineTotal = $qty * $price;
                $subtotal += $lineTotal;
                $lineItems[] = [
                    'order_item_id' => !empty($it['order_item_id']) ? (int) $it['order_item_id'] : null,
                    'description' => trim($it['description']),
                    'quantity' => $qty,
                    'unit' => trim($it['unit']),
                    'unit_price' => $price,
                    'line_total' => $lineTotal,
                    'sort_order' => $idx + 1,
                ];
            }

            $discountType = $validated['discount_type'];
            $discountValue = (float) ($validated['discount_value'] ?? 0);
            $discountAmount = match ($discountType) {
                'percent' => ($subtotal * $discountValue) / 100,
                'fixed' => min($subtotal, $discountValue),
                default => 0,
            };

            $taxableBase = max(0, $subtotal - $discountAmount);
            $taxPercent = (float) $validated['tax_percent'];
            $taxAmount = ($taxableBase * $taxPercent) / 100;
            $totalAmount = $taxableBase + $taxAmount;

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'order_id' => $order->id,
                'version' => 1,
                'invoice_date' => $invoiceDate,
                'due_date' => $validated['due_date'] ?? null,
                'subtotal' => $subtotal,
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'tax_percent' => $taxPercent,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'payment_status' => 'draft',
                'paid_amount' => 0,
                'customer_snapshot' => [
                    'name' => $order->customer->name,
                    'company_brand' => $order->customer->company_brand,
                    'whatsapp_number' => $order->customer->whatsapp_number,
                    'email' => $order->customer->email,
                    'address' => $order->customer->address,
                ],
                'bank_info_snapshot' => [
                    'bank_name' => $settings['bank_name'] ?? '',
                    'account_no' => $settings['bank_account_no'] ?? '',
                    'account_name' => $settings['bank_account_name'] ?? '',
                ],
                'notes' => !empty($validated['notes']) ? trim($validated['notes']) : null,
                'created_by' => $user->id,
            ]);

            foreach ($lineItems as $li) {
                InvoiceItem::create(array_merge($li, ['invoice_id' => $invoice->id]));
            }

            InvoiceRevision::create([
                'invoice_id' => $invoice->id,
                'version' => 1,
                'snapshot_json' => [
                    'invoice_number' => $invoice->invoice_number,
                    'subtotal' => $subtotal,
                    'discount_type' => $discountType,
                    'discount_value' => $discountValue,
                    'tax_percent' => $taxPercent,
                    'tax_amount' => $taxAmount,
                    'total_amount' => $totalAmount,
                    'items' => $lineItems,
                ],
                'change_reason' => 'Penerbitan awal invoice versi 1',
                'revised_by' => $user->id,
                'created_at' => now(),
            ]);

            return $invoice;
        });

        return redirect()->route('invoices.show', $invoice)->with('success', "Invoice {$invoice->invoice_number} berhasil diterbitkan.");
    }

    public function show(Invoice $invoice) {
        $invoice->load([
            'order.customer',
            'order.category',
            'createdBy',
            'items',
            'revisions.revisedBy',
            'payments.recordedBy',
        ]);
        $settings = SystemSetting::getMap();
        $templates = MessageTemplate::where('is_active', true)->orderBy('id')->get();

        return view('invoices.show', compact('invoice', 'settings', 'templates'));
    }

    public function edit(Invoice $invoice) {
        $invoice->load(['order.customer', 'items']);
        return view('invoices.edit', compact('invoice'));
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice) {
        $validated = $request->validated();
        $user = $request->user();

        DB::transaction(function () use ($validated, $invoice, $user) {
            $lineItems = [];
            $subtotal = 0;
            foreach ($validated['items'] as $idx => $it) {
                $qty = (float) $it['quantity'];
                $price = (float) $it['unit_price'];
                $lineTotal = $qty * $price;
                $subtotal += $lineTotal;
                $lineItems[] = [
                    'order_item_id' => !empty($it['order_item_id']) ? (int) $it['order_item_id'] : null,
                    'description' => trim($it['description']),
                    'quantity' => $qty,
                    'unit' => trim($it['unit']),
                    'unit_price' => $price,
                    'line_total' => $lineTotal,
                    'sort_order' => $idx + 1,
                ];
            }

            $discountType = $validated['discount_type'];
            $discountValue = (float) ($validated['discount_value'] ?? 0);
            $discountAmount = match ($discountType) {
                'percent' => ($subtotal * $discountValue) / 100,
                'fixed' => min($subtotal, $discountValue),
                default => 0,
            };

            $taxableBase = max(0, $subtotal - $discountAmount);
            $taxPercent = (float) $validated['tax_percent'];
            $taxAmount = ($taxableBase * $taxPercent) / 100;
            $totalAmount = $taxableBase + $taxAmount;
            $nextVersion = $invoice->version + 1;

            $invoice->items()->delete();
            foreach ($lineItems as $li) {
                InvoiceItem::create(array_merge($li, ['invoice_id' => $invoice->id]));
            }

            $invoice->update([
                'version' => $nextVersion,
                'invoice_date' => $validated['invoice_date'],
                'due_date' => $validated['due_date'] ?? null,
                'subtotal' => $subtotal,
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'tax_percent' => $taxPercent,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'notes' => !empty($validated['notes']) ? trim($validated['notes']) : null,
            ]);

            InvoiceRevision::create([
                'invoice_id' => $invoice->id,
                'version' => $nextVersion,
                'snapshot_json' => [
                    'invoice_number' => $invoice->invoice_number,
                    'subtotal' => $subtotal,
                    'discount_type' => $discountType,
                    'discount_value' => $discountValue,
                    'tax_percent' => $taxPercent,
                    'tax_amount' => $taxAmount,
                    'total_amount' => $totalAmount,
                    'items' => $lineItems,
                ],
                'change_reason' => !empty($validated['change_reason'])
                    ? trim($validated['change_reason'])
                    : "Revisi invoice versi {$nextVersion}",
                'revised_by' => $user->id,
                'created_at' => now(),
            ]);
        });

        return redirect()->route('invoices.show', $invoice)->with('success', "Invoice berhasil direvisi ke versi v{$invoice->fresh()->version}.");
    }

    public function updatePaymentStatus(UpdateInvoicePaymentStatusRequest $request, Invoice $invoice) {
        $validated = $request->validated();

        // Decoupled: NEVER alters order overall_status or order_items status
        $invoice->update(['payment_status' => $validated['payment_status']]);

        return back()->with('success', 'Status pembayaran invoice berhasil diperbarui.');
    }

    public function recordPayment(RecordInvoicePaymentRequest $request, Invoice $invoice) {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $invoice, $request) {
            InvoicePayment::create([
                'invoice_id' => $invoice->id,
                'amount' => $validated['amount'],
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'] ?? null,
                'reference_no' => $validated['reference_no'] ?? null,
                'note' => $validated['note'] ?? null,
                'recorded_by' => $request->user()->id,
                'created_at' => now(),
            ]);

            $newPaid = $invoice->paid_amount + (float) $validated['amount'];
            $nextStatus = $invoice->payment_status;
            if ($invoice->total_amount > 0 && $newPaid >= $invoice->total_amount) {
                $nextStatus = 'paid';
            } elseif ($newPaid > 0) {
                $nextStatus = 'partially_paid';
            }

            $invoice->update([
                'paid_amount' => $newPaid,
                'payment_status' => $nextStatus,
            ]);
        });

        return back()->with('success', 'Pembayaran invoice berhasil dicatat.');
    }

    public function pdf(Invoice $invoice) {
        $invoice->load(['order.customer', 'items']);
        $settings = SystemSetting::getMap();

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice', 'settings'))
            ->setPaper('a4', 'portrait');

        return $pdf->download($invoice->invoice_number . '.pdf');
    }
}
