<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreInventoryRequest extends FormRequest
{
    /**
     * AUTHORIZE
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * RULES
     */
    public function rules(): array
    {
        return [
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'hsn_code' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:255',
            'country_of_origin' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'threshold' => 'required|integer|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'gst_rate' => 'nullable|string|max:50',
            'supplier_name' => 'nullable|string|max:255',
            'supplier_phone' => 'nullable|string|max:50',
            'supplier_email' => 'nullable|email|max:255',
            'supplier_address' => 'nullable|string',
        ];
    }

    /**
     * CUSTOM MESSAGES
     */
    public function messages(): array
    {
        return [
            'item_name.required' => 'Item Name is required',
            'category.required' => 'Category is required',
            'unit.required' => 'Unit of Measurement is required',
            'quantity.required' => 'Quantity is required',
            'quantity.integer' => 'Quantity must be an integer',
            'quantity.min' => 'Quantity cannot be negative',
            'threshold.required' => 'Low Stock Threshold is required',
            'threshold.integer' => 'Threshold must be an integer',
            'threshold.min' => 'Threshold cannot be negative',
            'purchase_price.required' => 'Purchase Price is required',
            'purchase_price.numeric' => 'Purchase Price must be a number',
            'purchase_price.min' => 'Purchase Price cannot be negative',
            'selling_price.required' => 'Selling Price is required',
            'selling_price.numeric' => 'Selling Price must be a number',
            'selling_price.min' => 'Selling Price cannot be negative',
            'supplier_email.email' => 'Please enter a valid email address',
        ];
    }
}
