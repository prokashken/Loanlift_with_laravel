<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceItemDetail extends Model
{
        protected $casts = [
        'detail_bullet' => 'array', // This will automatically convert JSON to an array
    ];
}
