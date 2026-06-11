<?php
// app/Http/Requests/Profile/DocumentUploadRequest.php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class DocumentUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Controller se config aayegi
        // Default empty — override hogi
        return $this->documentRules();
    }

    public function messages(): array
    {
        return $this->documentMessages();
    }

    // ─── Ye method controller override karega ──
    protected function documentRules(): array
    {
        return [];
    }

    protected function documentMessages(): array
    {
        return [];
    }
}