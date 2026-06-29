<?php

namespace App\Features\Sections\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Features\Sections\Contracts\SectionRepositoryInterface;
use App\Features\Sections\Models\Section;

class SectionRepository extends BaseRepository implements SectionRepositoryInterface
{
    public function __construct(Section $model)
    {
        parent::__construct($model);
    }

    public function getActiveOrdered()
    {
        return $this->model->where('status', 'active')
            ->ordered()
            ->get();
    }

    public function getBySlug(string $slug)
    {
        return $this->model->where('slug', $slug)->first();
    }
}
