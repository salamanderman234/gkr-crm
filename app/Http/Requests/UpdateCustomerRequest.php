<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest {
    public function authorize(): bool {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array {
        return [
            'name' => ['required', 'string', 'max:150'],
            'company_brand' => ['nullable', 'string', 'max:150'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'segment' => ['nullable', 'string', 'max:60'],
            'preferences' => ['nullable', 'string'],
        ];
    }
}
