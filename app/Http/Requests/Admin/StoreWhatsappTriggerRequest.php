<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreWhatsappTriggerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'trigger_event' => 'required',

            'message_content' => 'required',

            'status' => 'required',

        ];
    }

    public function messages(): array
    {
        return [

            'trigger_event.required' => 'Trigger Event is required',

            'message_content.required' => 'Message Content is required',

            'status.required' => 'Status is required',

        ];
    }
}