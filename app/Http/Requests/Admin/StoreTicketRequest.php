<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'issue_title'       => 'required|string|max:255',
            'issue_description' => 'required|string',
            'issue_category'    => 'required|string',
            'priority'          => 'required|string|in:low,medium,high,urgent',
            'attachment'        => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx|max:2048',
        ];
    }
}
