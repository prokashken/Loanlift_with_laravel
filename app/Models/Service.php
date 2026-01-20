<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $casts = [
        'qa_pairs' => 'array', // This will automatically convert JSON to an array
    ];
}
