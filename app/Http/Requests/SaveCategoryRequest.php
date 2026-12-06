<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveCategoryRequest extends FormRequest {
    public function authorize(): bool {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array {
        return [
            'id' => ['nullable', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'default_division_id' => ['nullable', 'exists:divisions,id'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
