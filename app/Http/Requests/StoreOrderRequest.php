<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest {
    public function authorize(): bool {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array {
        return [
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
        ];
    }
}
