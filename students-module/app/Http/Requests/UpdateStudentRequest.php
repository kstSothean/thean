<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $studentId = $this->route('student') instanceof \App\Models\Student
            ? $this->route('student')->id
            : $this->route('student');

        return [
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'code' => [
                'required',
                'alpha_num',
                'max:50',
                Rule::unique('students', 'code')->ignore($studentId),
            ],
            'name' => ['required', 'string', 'max:150'],
            'gender' => ['required', 'in:M,F'],
            'dob' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:255'],
            'guardian_name' => ['nullable', 'string', 'max:150'],
        ];
    }
}

