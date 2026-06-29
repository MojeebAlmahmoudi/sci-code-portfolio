<?php

declare(strict_types=1);

namespace App\Features\ProjectRequests\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'company', 'project_type', 'budget_range',
        'deadline', 'description', 'file_path', 'status', 'reply', 'replied_at'
    ];

    protected $casts = [
        'deadline' => 'date',
        'replied_at' => 'datetime',
    ];

    /**
     * Update the status of the project request.
     */
    public function updateStatus(string $status): void
    {
        $this->update(['status' => $status]);
    }
}
