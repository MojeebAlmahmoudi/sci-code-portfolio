<?php

namespace App\Core\Contracts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

interface RepositoryInterface
{
    /**
     * Get all instances of model.
     */
    public function all(): Collection;

    /**
     * Find a model by its primary key.
     */
    public function find(int $id): ?Model;

    /**
     * Find a model by its primary key or throw an exception.
     */
    public function findOrFail(int $id): Model;

    /**
     * Create a new record in the database.
     */
    public function create(array $data): Model;

    /**
     * Update a record in the database.
     */
    public function update(int $id, array $data): Model;

    /**
     * Delete a record from the database.
     */
    public function delete(int $id): bool;

    /**
     * Paginate the results.
     */
    public function paginate(int $perPage = 15);
}
