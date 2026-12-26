<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', 'unique:programs,code'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'base_fee' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'tuition_fee' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
