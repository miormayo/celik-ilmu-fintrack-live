<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmitPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $isParent = $this->user()?->isParent() ?? true;

        return [
            'amount_paid' => ['required', 'numeric', 'min:1', 'max:99999.99'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', Rule::in(['fpx_transfer', 'qr_pay', 'cash'])],
            'proof_file' => [
                $isParent ? 'required' : 'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
            'remarks' => ['nullable', 'string', 'max:500'],
            'auto_approve' => ['nullable', 'boolean'],
        ];
    }
}
