<?php

namespace App\Features\Blog\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface CategoryRepositoryInterface extends RepositoryInterface
{
    public function getActive();
}
