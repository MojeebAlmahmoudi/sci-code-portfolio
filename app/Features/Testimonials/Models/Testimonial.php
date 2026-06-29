<?php

namespace App\Features\Testimonials\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Testimonial extends Model
{
    use HasTranslations;

    public $translatable = ['client_name', 'client_title', 'content'];

    protected $fillable = [
        'client_name', 'client_title', 'client_image', 'content',
        'rating', 'sort_order', 'is_visible'
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_visible' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function toggleVisibility()
    {
        $this->update(['is_visible' => !$this->is_visible]);
    }
}
