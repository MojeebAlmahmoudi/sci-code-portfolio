<?php

namespace App\Features\Projects\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface ProjectRepositoryInterface extends RepositoryInterface
{
    public function getPublished();
}
