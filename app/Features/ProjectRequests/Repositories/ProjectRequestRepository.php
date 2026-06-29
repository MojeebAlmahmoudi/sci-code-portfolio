<?php

declare(strict_types=1);

namespace App\Features\ProjectRequests\Repositories;

use App\Features\ProjectRequests\Models\ProjectRequest;
use Illuminate\Support\Collection;

class ProjectRequestRepository implements ProjectRequestRepositoryInterface
{
    /**
     * Get all project requests.
     */
    public function getAll(): Collection
    {
        return ProjectRequest::orderBy('created_at', 'desc')->get();
    }

    /**
     * Find a project request by ID.
     */
    public function getById(int $id): ?ProjectRequest
    {
        return ProjectRequest::find($id);
    }

    /**
     * Create a new project request.
     */
    public function create(array $data): ProjectRequest
    {
        return ProjectRequest::create($data);
    }

    /**
     * Delete a project request.
     */
    public function delete(int $id): bool
    {
        $request = $this->getById($id);
        if ($request) {
            return (bool) $request->delete();
        }
        return false;
    }
}
