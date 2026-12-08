<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCrmInteractionRequest;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCrmInteractionStatusRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\CrmInteraction;
use App\Models\Customer;
use App\Services\CrmService;
use Illuminate\Http\Request;

class CustomerController extends Controller {
    public function index(Request $request) {
        $q = trim((string) $request->get('q', ''));
        $segment = trim((string) $request->get('segment', ''));
        $perPage = in_array((int) $request->get('per_page', 10), [10, 25, 50], true)
            ? (int) $request->get('per_page', 10)
            : 10;

        $customers = Customer::query()
            ->withCount('orders')
            ->when($segment !== '', fn ($query) => $query->where('segment', $segment))
            ->when($q !== '', function ($query) use ($q) {
                $digits = preg_replace('/\D+/', '', $q);
                $query->where(function ($sub) use ($q, $digits) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('company_brand', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                    if ($digits !== '') {
                        $sub->orWhere('whatsapp_number', 'like', "%{$digits}%");
                    }
                });
            })
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        return view('customers.index', compact('customers', 'q', 'segment', 'perPage'));
    }

    public function create() {
        return view('customers.create');
    }

    public function store(StoreCustomerRequest $request) {
        $validated = $request->validated();

        $normalizedWa = CrmService::normalizeWhatsAppNumber($validated['whatsapp_number']);
        if (strlen($normalizedWa) < 9) {
            return back()->withErrors(['whatsapp_number' => 'Format Nomor WhatsApp tidak valid.'])->withInput();
        }

        $existing = Customer::where('whatsapp_number', $normalizedWa)->first();
        if ($existing) {
            return back()->withErrors([
                'whatsapp_number' => "Pelanggan dengan nomor WhatsApp {$normalizedWa} sudah terdaftar ({$existing->name}).",
            ])->withInput();
        }

        Customer::create([
            'name' => trim($validated['name']),
            'company_brand' => !empty($validated['company_brand']) ? trim($validated['company_brand']) : null,
            'whatsapp_number' => $normalizedWa,
            'email' => !empty($validated['email']) ? trim($validated['email']) : null,
            'address' => !empty($validated['address']) ? trim($validated['address']) : null,
            'notes' => !empty($validated['notes']) ? trim($validated['notes']) : null,
            'segment' => !empty($validated['segment']) ? trim($validated['segment']) : null,
            'preferences' => !empty($validated['preferences']) ? trim($validated['preferences']) : null,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil disimpan.');
    }

    public function show(Customer $customer) {
        $customer->load([
            'orders.category',
            'orders.invoice',
            'crmInteractions.createdBy',
            'crmInteractions.order',
        ]);

        $totalInvoiced = $customer->orders->sum(fn ($o) => (float) ($o->invoice?->total_amount ?? 0));
        $totalPaid = $customer->orders->sum(fn ($o) => (float) ($o->invoice?->paid_amount ?? 0));

        return view('customers.show', compact('customer', 'totalInvoiced', 'totalPaid'));
    }

    public function edit(Customer $customer) {
        return view('customers.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer) {
        $validated = $request->validated();

        $normalizedWa = CrmService::normalizeWhatsAppNumber($validated['whatsapp_number']);
        if (strlen($normalizedWa) < 9) {
            return back()->withErrors(['whatsapp_number' => 'Format Nomor WhatsApp tidak valid.'])->withInput();
        }

        $dup = Customer::where('whatsapp_number', $normalizedWa)
            ->where('id', '!=', $customer->id)
            ->first();
        if ($dup) {
            return back()->withErrors([
                'whatsapp_number' => "Nomor WhatsApp {$normalizedWa} sudah digunakan pelanggan lain ({$dup->name}).",
            ])->withInput();
        }

        $customer->update([
            'name' => trim($validated['name']),
            'company_brand' => !empty($validated['company_brand']) ? trim($validated['company_brand']) : null,
            'whatsapp_number' => $normalizedWa,
            'email' => !empty($validated['email']) ? trim($validated['email']) : null,
            'address' => !empty($validated['address']) ? trim($validated['address']) : null,
            'notes' => !empty($validated['notes']) ? trim($validated['notes']) : null,
            'segment' => !empty($validated['segment']) ? trim($validated['segment']) : null,
            'preferences' => !empty($validated['preferences']) ? trim($validated['preferences']) : null,
        ]);

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function storeInteraction(StoreCrmInteractionRequest $request, Customer $customer) {
        $validated = $request->validated();

        $complaintStatus = null;
        if ($validated['interaction_type'] === 'complaint') {
            $complaintStatus = $validated['complaint_status'] ?? 'open';
        }

        CrmInteraction::create([
            'customer_id' => $customer->id,
            'order_id' => !empty($validated['order_id']) ? (int) $validated['order_id'] : null,
            'interaction_type' => $validated['interaction_type'],
            'channel' => $validated['channel'],
            'summary' => trim($validated['summary']),
            'complaint_status' => $complaintStatus,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('customers.show', $customer)->with('success', 'Catatan interaksi CRM berhasil disimpan.');
    }

    public function updateComplaintStatus(UpdateCrmInteractionStatusRequest $request, CrmInteraction $interaction) {
        $validated = $request->validated();
        $interaction->update([
            'complaint_status' => $validated['complaint_status'],
        ]);

        return back()->with('success', 'Status keluhan pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer) {
        if ($customer->orders()->exists()) {
            return back()->withErrors(['customer' => 'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat order.']);
        }

        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
