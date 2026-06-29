<?php

namespace App\Features\Sections\Models;

use App\Core\Traits\Toggleable;
use App\Core\Traits\Sortable;
use App\Core\Traits\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Section extends Model
{
    use HasFactory, SoftDeletes, Toggleable, Sortable, Sluggable, HasTranslations;

    public $translatable = ['title', 'content'];

    protected $fillable = [
        'title',
        'slug',
        'content',
        'type',
        'image',
        'sort_order',
        'status',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];
}
