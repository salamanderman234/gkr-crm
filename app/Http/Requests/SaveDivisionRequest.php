<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveDivisionRequest extends FormRequest {
    public function authorize(): bool {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array {
        return [
            'id' => ['nullable', 'exists:divisions,id'],
            'name' => ['required', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
