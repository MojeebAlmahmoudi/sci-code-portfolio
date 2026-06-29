<?php

namespace App\Features\Skills\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Features\Skills\Contracts\SkillRepositoryInterface;
use App\Features\Skills\Models\Skill;

class SkillRepository extends BaseRepository implements SkillRepositoryInterface
{
    public function __construct(Skill $model)
    {
        parent::__construct($model);
    }

    public function getVisible()
    {
        return $this->model->where('is_visible', true)->orderBy('sort_order')->get();
    }
}
