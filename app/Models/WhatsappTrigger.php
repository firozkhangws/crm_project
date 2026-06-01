<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappTrigger extends Model
{
    use HasFactory;

    protected $fillable = [
        'trigger_event',
        'message_content',
        'status'
    ];
}
