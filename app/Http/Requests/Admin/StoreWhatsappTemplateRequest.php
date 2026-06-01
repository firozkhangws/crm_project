<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreWhatsappTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'template_id' => 'required',

            'template_name' => 'required',

            'used_for' => 'required',

            'last_edited' => 'required',

            'status' => 'required',

        ];
    }

    public function messages(): array
    {
        return [

            'template_id.required' => 'Template ID is required',

            'template_name.required' => 'Template Name is required',

            'used_for.required' => 'Used For field is required',

            'last_edited.required' => 'Last Edited date is required',

            'status.required' => 'Status is required',

        ];
    }
}
