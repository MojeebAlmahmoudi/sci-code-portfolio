<?php

namespace App\Features\Sections\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface SectionRepositoryInterface extends RepositoryInterface
{
    /**
     * Get all active sections ordered by sort_order.
     */
    public function getActiveOrdered();

    /**
     * Get a section by its slug.
     */
    public function getBySlug(string $slug);
}
