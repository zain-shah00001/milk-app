<?php
// app/Http/Requests/Profile/PersonalInfoRequest.php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class PersonalInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone'   => 'required|string|max:20',
            'dob'     => 'required|date|before:-18 years',
            'city'    => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'country' => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'dob.before' => 'You must be at least 18 years old.',
        ];
    }
}