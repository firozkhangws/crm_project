<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [

        'invoice_format',
        'invoice_date',
        'due_date',
        'payment_terms',
        'client_id',
        'items',
        'tax_type',
        'tax_rate',
        'apply_tax_on',

    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
