<?php
namespace App\Models;


use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    protected $guard_name = 'admin';

    protected $fillable = [
        'name', 'email', 'password', 'phone_number', 'profile_pic','role'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}
