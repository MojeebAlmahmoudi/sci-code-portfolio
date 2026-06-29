<?php

namespace App\Features\Timeline\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface TimelineRepositoryInterface extends RepositoryInterface
{
    public function getActive();
}
