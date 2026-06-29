<?php

namespace App\Features\Newsletter\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'subject', 'content', 'status', 'recipients_count', 'sent_at'
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'recipients_count' => 'integer',
    ];
}
