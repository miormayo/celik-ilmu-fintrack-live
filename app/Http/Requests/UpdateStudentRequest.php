<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $studentId = $this->route('student')?->id;

        return [
            'user_id' => ['required', 'exists:users,id'],
            'program_id' => ['required', 'exists:programs,id'],
            'full_name' => ['required', 'string', 'max:150'],
            'ic_number' => ['required', 'string', 'max:20', Rule::unique('students', 'ic_number')->ignore($studentId)],
            'school_name' => ['nullable', 'string', 'max:150'],
            'registered_date' => ['required', 'date'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'support_doc' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ];
    }
}
