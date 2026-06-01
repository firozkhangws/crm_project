<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'client_name',
        'category',
        'industry',
        'website',
        'contact_person',
        'designation',
        'primary_phone',
        'alternate_phone',
        'email',
        'address',
        'country',
        'state',
        'city',
        'pincode',
        'gst_number',
        'pan_number',
        'gst_type',
        'assigned_to',
        'credit_limit',
        'payment_terms',
        'payment_mode',
        'auto_payment_reminder',
        'reminder_schedule',
        'status',
    ];

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
