<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['external_id', 'payload', 'fetched_at'];

    protected $casts = [
        'payload' => 'array',
        'fetched_at' => 'datetime',
    ];
}
