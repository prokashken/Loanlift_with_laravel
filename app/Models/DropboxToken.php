<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DropboxToken extends Model
{
   protected $fillable = [
        'user_id',
        'access_token',
        'refresh_token',
        'expires_in',
        'token_expires_at',
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
    ];
}
