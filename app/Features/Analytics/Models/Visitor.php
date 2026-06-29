<?php

namespace App\Features\Analytics\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $fillable = [
        'ip_address', 'user_agent', 'url_visited', 'referer', 'visited_at'
    ];

    protected $casts = [
        'visited_at' => 'datetime',
    ];
}
