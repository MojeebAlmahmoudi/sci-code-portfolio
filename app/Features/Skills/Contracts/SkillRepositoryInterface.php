<?php

namespace App\Features\Skills\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface SkillRepositoryInterface extends RepositoryInterface
{
    public function getVisible();
}
