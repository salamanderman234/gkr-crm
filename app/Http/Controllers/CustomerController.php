<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\CrmService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $perPage = in_array((int) $request->get('per_page', 10), [10, 25, 50], true)
            ? (int) $request->get('per_page', 10)
            : 10;

        $customers = Customer::query()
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

        return view('customers.index', compact('customers', 'q', 'perPage'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'company_brand' => ['nullable', 'string', 'max:150'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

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
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil disimpan.');
    }

    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'company_brand' => ['nullable', 'string', 'max:150'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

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
        ]);

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->orders()->exists()) {
            return back()->withErrors(['customer' => 'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat order.']);
        }

        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
