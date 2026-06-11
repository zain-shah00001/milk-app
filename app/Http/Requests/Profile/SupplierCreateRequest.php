<?php
// app/Http/Requests/Profile/SupplierCreateRequest.php

namespace App\Http\Requests\Profile;

class SupplierCreateRequest extends DocumentUploadRequest
{
    protected function documentRules(): array
    {
        return [
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'phone'    => 'nullable|string|max:20',
        ];
    }

    protected function documentMessages(): array
    {
        return [
            'name.required'    => 'Supplier name is required.',
            'email.required'   => 'Supplier email is required.',
            'email.unique'     => 'This email is already registered.',
            'password.required'=> 'Password is required.',
            'password.min'     => 'Password must be at least 8 characters.',
        ];
    }
}