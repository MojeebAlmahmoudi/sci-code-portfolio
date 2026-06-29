<?php

declare(strict_types=1);

namespace App\Features\Resources\Models;

use App\Core\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    use HasFactory, HasTranslations;

    public array $translatable = [
        'title', 'description'
    ];

    protected $fillable = [
        'title', 'slug', 'description', 'file_path', 'download_count', 'is_gated', 'is_active', 'sort_order'
    ];

    protected $casts = [
        'download_count' => 'integer',
        'is_gated' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function toggleStatus(): void
    {
        $this->update(['is_active' => !$this->is_active]);
    }

    public function incrementDownloads(): void
    {
        $this->increment('download_count');
    }
}
