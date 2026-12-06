<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoicePaymentStatusRequest extends FormRequest {
    public function authorize(): bool {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array {
        return [
            'payment_status' => ['required', 'in:draft,sent,partially_paid,paid,overdue,cancelled'],
        ];
    }
}
