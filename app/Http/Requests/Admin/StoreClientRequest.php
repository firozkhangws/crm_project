<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Set to true since we are using middleware for auth
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'client_name'   => 'required|string|max:255',
            'primary_phone' => 'required|string|max:20',
            'email'         => 'nullable|email|max:255',
            'city'          => 'required|string|max:255',
            'status'        => 'nullable|string|in:Active,Pending,Inactive',
            'category'      => 'nullable|string',
        ];
    }
}
