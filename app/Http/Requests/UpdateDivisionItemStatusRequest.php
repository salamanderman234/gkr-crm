<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDivisionItemStatusRequest extends FormRequest {
    public function authorize(): bool {
        $user = $this->user();
        if (!$user) {
            return false;
        }
        if ($user->isAdmin()) {
            return true;
        }
        $orderItem = $this->route('orderItem');
        return $user->isDivision() && $orderItem && $orderItem->division_id === $user->division_id;
    }

    public function rules(): array {
        return [
            'status_id' => ['required', 'exists:item_statuses,id'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
