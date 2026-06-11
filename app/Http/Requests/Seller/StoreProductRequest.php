<?php

namespace App\Http\Requests\Seller;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // app/Http/Requests/Seller/StoreProductRequest.php mein add karo:

public function rules(): array
{
    return [
        'name'            => 'required|string|max:255',
        'description'     => 'nullable|string',
        'price'           => 'required|numeric|min:1',
        'stock'           => 'required|integer|min:0',
        'image'           => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'low_stock_alert' => 'nullable|integer|min:1', // ← ADD
    ];
}
}


