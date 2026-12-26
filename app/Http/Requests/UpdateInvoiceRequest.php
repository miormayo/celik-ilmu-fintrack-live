<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'due_date' => ['required', 'date'],
            'base_amount' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'tuition_amount' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'overtime_amount' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'status' => ['required', Rule::in(['unpaid', 'pending', 'paid'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
