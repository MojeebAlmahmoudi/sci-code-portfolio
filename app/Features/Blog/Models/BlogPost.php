<?php

namespace App\Features\Blog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class BlogPost extends Model
{
    use HasTranslations;

    public $translatable = ['title', 'excerpt', 'content'];

    protected $fillable = [
        'category_id', 'title', 'slug', 'excerpt', 'content',
        'image', 'status', 'is_featured', 'views', 'published_at'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'views' => 'integer',
        'published_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function toggleStatus()
    {
        $this->update([
            'status' => $this->status === 'published' ? 'draft' : 'published'
        ]);
    }
}
