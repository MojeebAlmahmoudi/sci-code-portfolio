<?php

namespace App\Features\Services\Models;

use App\Core\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasTranslations;

    public array $translatable = [
        'title', 'description', 'benefits', 'process', 'faq'
    ];

    protected $fillable = [
        'title', 'slug', 'description', 'benefits', 'technologies', 'process', 'faq',
        'icon', 'starting_price', 'sort_order', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starting_price' => 'decimal:2',
        'sort_order' => 'integer',
        'technologies' => 'array',
    ];

    public function toggleStatus(): void
    {
        $this->update(['is_active' => !$this->is_active]);
    }
}

