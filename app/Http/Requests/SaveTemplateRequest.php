<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveTemplateRequest extends FormRequest {
    public function authorize(): bool {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array {
        return [
            'id' => ['nullable', 'exists:message_templates,id'],
            'code' => ['nullable', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string'],
        ];
    }
}
