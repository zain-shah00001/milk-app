<?php
namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseRequest;
use App\Http\Messages\Auth\LoginMessages;

class LoginRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'email'    => 'required|email',
            'password' => 'required|string',
        ];
    }

    // public function messages(): array
    // {
    //     return LoginMessages::rules();
    // }
}