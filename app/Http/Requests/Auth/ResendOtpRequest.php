<?php
namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseRequest;
use App\Http\Messages\Auth\OtpMessages;

class ResendOtpRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'email' => 'required|email|exists:users,email',
        ];
    }

    public function messages(): array
    {
        return OtpMessages::rules();
    }
}