<?php

namespace App\Features\Blog\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface BlogRepositoryInterface extends RepositoryInterface
{
    public function getPublished();
}
