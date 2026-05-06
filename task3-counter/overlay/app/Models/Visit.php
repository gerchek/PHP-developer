<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = [
        'ip', 'city', 'country', 'device_type', 'browser', 'os',
        'user_agent', 'page_url', 'referrer', 'visited_at',
    ];

    protected $casts = [
        'visited_at' => 'datetime',
    ];
}
