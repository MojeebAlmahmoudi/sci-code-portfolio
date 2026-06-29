<?php

namespace App\Features\Resume\Models;

use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    protected $fillable = [
        'title', 'file_path', 'file_name', 'is_active', 'downloads'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'downloads' => 'integer',
    ];

    public function activate()
    {
        // Deactivate all others first
        static::where('id', '!=', $this->id)->update(['is_active' => false]);
        $this->update(['is_active' => true]);
    }

    public function incrementDownloads()
    {
        $this->increment('downloads');
    }
}
