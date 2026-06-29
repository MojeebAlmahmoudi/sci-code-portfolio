<?php

namespace App\Features\Projects\Models;

use App\Core\Enums\Status;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Project extends Model
{
    use HasTranslations, HasFactory;

    public $translatable = ['title', 'description'];

    protected $fillable = [
        'title', 'slug', 'description', 'client', 'url', 'github_url',
        'technologies', 'image', 'status', 'is_featured', 'sort_order', 'completed_at',
        'project_url', 'technologies_used', 'image_path', 'completion_date', 'content'
    ];

    protected $casts = [
        'status' => Status::class,
        'technologies' => 'array',
        'is_featured' => 'boolean',
        'completed_at' => 'datetime',
    ];

    protected static function newFactory()
    {
        return \App\Features\Projects\Database\Factories\ProjectFactory::new();
    }

    public function toggleStatus(): void
    {
        $this->update([
            'status' => $this->status === Status::PUBLISHED ? Status::DRAFT : Status::PUBLISHED
        ]);
    }

    // --- Aliases/Accessors & Mutators for User-Requested Fields ---

    public function getProjectUrlAttribute(): ?string
    {
        return $this->url;
    }

    public function setProjectUrlAttribute(?string $value): void
    {
        $this->attributes['url'] = $value;
    }

    public function getTechnologiesUsedAttribute(): ?array
    {
        return $this->technologies;
    }

    public function setTechnologiesUsedAttribute(?array $value): void
    {
        $this->attributes['technologies'] = $value;
    }

    public function getImagePathAttribute(): ?string
    {
        return $this->image;
    }

    public function setImagePathAttribute(?string $value): void
    {
        $this->attributes['image'] = $value;
    }

    public function getCompletionDateAttribute(): ?\DateTimeInterface
    {
        return $this->completed_at;
    }

    public function setCompletionDateAttribute($value): void
    {
        $this->attributes['completed_at'] = $value;
    }

    public function getContentAttribute()
    {
        return $this->getAttribute('description');
    }

    public function setContentAttribute($value): void
    {
        $this->setAttribute('description', $value);
    }
}

