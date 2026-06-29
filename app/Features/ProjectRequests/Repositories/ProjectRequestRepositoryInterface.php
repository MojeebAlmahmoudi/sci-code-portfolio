<?php

declare(strict_types=1);

namespace App\Features\ProjectRequests\Repositories;

use App\Features\ProjectRequests\Models\ProjectRequest;
use Illuminate\Support\Collection;

interface ProjectRequestRepositoryInterface
{
    /**
     * Get all project requests.
     */
    public function getAll(): Collection;

    /**
     * Find a project request by ID.
     */
    public function getById(int $id): ?ProjectRequest;

    /**
     * Create a new project request.
     */
    public function create(array $data): ProjectRequest;

    /**
     * Delete a project request.
     */
    public function delete(int $id): bool;
}
