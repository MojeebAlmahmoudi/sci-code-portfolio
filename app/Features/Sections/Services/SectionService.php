<?php

namespace App\Features\Sections\Services;

use App\Core\Services\BaseService;
use App\Features\Sections\Contracts\SectionRepositoryInterface;

class SectionService extends BaseService
{
    public function __construct(SectionRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * Get all sections for the public site view.
     */
    public function getSiteSections()
    {
        return $this->repository->getActiveOrdered();
    }

    /**
     * Toggle section status.
     */
    public function toggleStatus(int $id): void
    {
        $section = $this->getById($id);
        if ($section) {
            $section->toggleStatus();
        }
    }
}
