<?php

namespace App\Features\Certifications\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Certification extends Model
{
    use HasTranslations;

    public $translatable = ['name', 'organization'];

    protected $fillable = [
        'name', 'organization', 'issue_date', 'expiration_date',
        'credential_id', 'credential_url', 'image', 'sort_order', 'is_visible'
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiration_date' => 'date',
        'is_visible' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function toggleVisibility()
    {
        $this->update(['is_visible' => !$this->is_visible]);
    }
}
