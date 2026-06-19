<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVendorRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'vendor_code' => ['nullable', 'string', 'max:255', 'unique:vendors,vendor_code'],
            'slug' => ['nullable', 'string', 'max:255'],
            'tax_id' => ['nullable', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'website' => ['nullable', 'url', 'max:255'],
            'payment_term_id' => ['nullable', 'integer', 'exists:payment_terms,id'],
            'is_recurring' => ['nullable', 'boolean'],
            'status' => ['nullable', 'in:Registered,Draft'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Vendor name is required.',
            'name.string' => 'Vendor name must be a string.',
            'name.max' => 'Vendor name must not exceed 255 characters.',
            'vendor_code.unique' => 'This vendor code already exists.',
            'contact_email.email' => 'Please provide a valid email address.',
            'phone.max' => 'Phone number must not exceed 20 characters.',
            'address.max' => 'Address must not exceed 1000 characters.',
            'website.url' => 'Please provide a valid website URL.',
            'payment_term_id.exists' => 'The selected payment term does not exist.',
            'status.in' => 'Status must be either Registered or Draft.',
        ];
    }
}
