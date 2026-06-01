<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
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

            'invoice_format' => 'required',

            'invoice_date' => 'required|date',

            'due_date' => 'required|date|after_or_equal:invoice_date',

            'payment_terms' => 'required',

            'client_id' => 'required|exists:clients,id',

            'items' => 'required',

            'tax_type' => 'required',

            'tax_rate' => 'required',

            'apply_tax_on' => 'required',

        ];

    }

    /**
     * CUSTOM MESSAGE
     */

    public function messages(): array
    {

        return [

            'invoice_format.required' => 'Invoice Format is required',

            'invoice_date.required' => 'Invoice Date is required',

            'due_date.required' => 'Due Date is required',

            'due_date.after_or_equal' => 'Due Date must be greater than Invoice Date',

            'payment_terms.required' => 'Payment Terms is required',

            'client_id.required' => 'Please select client',

            'client_id.exists' => 'Selected client invalid',

            'items.required' => 'Please add invoice items',

            'tax_type.required' => 'Tax Type is required',

            'tax_rate.required' => 'Tax Rate is required',

            'apply_tax_on.required' => 'Apply Tax On field is required',

        ];

    }

}