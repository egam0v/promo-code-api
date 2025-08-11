<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidatePromoCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'required|string|max:100',
            'customer_id' => 'required|integer|min:1',
            'order_total' => 'required|numeric|min:0',
        ];
    }
}
