<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSession extends Model
{
    protected $fillable = [

        'user_id',

        'token',

        'ip_address',

        'user_agent',

        'device',

        'last_activity',

        'expires_at',

        'is_active',
    ];
}