<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePurchaseRequestRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'vendor_id' => ['required', 'exists:vendors,id'],
            'period' => ['nullable', 'string'],
            'location' => ['nullable', 'string'],
            'top' => ['nullable', 'string'],
            'delivery_time' => ['nullable', 'string'],
            'delivery_place' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'amount' => ['nullable', 'numeric'],
        ];
    }
}
