<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportPromoCodesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'promotion_id' => 'required|exists:promotions,id',
            'usage_limit' => 'required|integer|min:1',
            'min_order_sum' => 'nullable|numeric|min:0',
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ];
    }
}
