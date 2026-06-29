<?php

namespace App\Features\Skills\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Skill extends Model
{
    use HasTranslations;

    public $translatable = ['name'];

    protected $fillable = [
        'name', 'category', 'proficiency', 'icon', 'color', 'sort_order', 'is_visible'
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'proficiency' => 'integer',
        'sort_order' => 'integer',
    ];

    public function toggleVisibility()
    {
        $this->update([
            'is_visible' => !$this->is_visible
        ]);
    }
}
