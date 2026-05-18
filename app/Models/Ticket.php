<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_id',
        'issue_title',
        'issue_description',
        'issue_category',
        'priority',
        'status',
        'raised_by',
        'attachment'
    ];
}
