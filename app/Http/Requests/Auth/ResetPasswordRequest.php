<?php
namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseRequest;
use App\Http\Messages\Auth\PasswordMessages;

class ResetPasswordRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'email'                 => 'required|email|exists:users,email',
            'otp'                   => 'required|string|size:6',
            'password'              => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
        ];
    }

    public function messages(): array
    {
        return PasswordMessages::reset();
    }
}