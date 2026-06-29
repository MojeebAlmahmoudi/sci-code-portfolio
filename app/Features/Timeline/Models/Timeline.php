<?php

namespace App\Features\Timeline\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Timeline extends Model
{
    use HasTranslations;

    public $translatable = ['title', 'company', 'description'];

    protected $fillable = [
        'title', 'company', 'type', 'start_date', 'end_date', 'is_current', 
        'description', 'sort_order', 'is_active'
    ];

    protected $casts = [
        'is_current' => 'boolean',
        'is_active' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
        'sort_order' => 'integer',
    ];

    public function toggleStatus()
    {
        $this->update(['is_active' => !$this->is_active]);
    }
}
