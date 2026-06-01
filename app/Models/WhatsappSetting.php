<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'api_provider',
        'connected_number',
        'business_name',
        'connected_since',
        'last_message_sent',
        'messages_sent_month',
        'is_connected'
    ];
}
