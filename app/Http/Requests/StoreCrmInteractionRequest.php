<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCrmInteractionRequest extends FormRequest {
    public function authorize(): bool {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array {
        return [
            'order_id' => ['nullable', 'exists:orders,id'],
            'interaction_type' => ['required', 'in:follow_up,complaint,note,consultation'],
            'channel' => ['required', 'in:whatsapp,phone,email,meeting,other'],
            'summary' => ['required', 'string'],
            'complaint_status' => ['nullable', 'in:open,in_progress,resolved'],
        ];
    }
}
