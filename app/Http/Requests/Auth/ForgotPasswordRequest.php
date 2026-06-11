<?php
namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseRequest;
use App\Http\Messages\Auth\PasswordMessages;

class ForgotPasswordRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'email' => 'required|email|exists:users,email',
        ];
    }

    public function messages(): array
    {
        return PasswordMessages::forgot();
    }
}