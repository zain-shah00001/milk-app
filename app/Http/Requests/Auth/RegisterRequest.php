<?php
namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseRequest;
use App\Http\Messages\Auth\RegisterMessages;

class RegisterRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
             'role' => 'required|in:buyer,seller,delivery_boy,supplier',
        ];
    }

    public function messages(): array
    {
        return RegisterMessages::messages();
    }
}