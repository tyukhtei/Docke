<?php

namespace App\Models;

use Orchid\Platform\Models\User as OrchidUser;

class User extends OrchidUser
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'permissions',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'permissions' => 'array',
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}

