<?php

namespace App\Features\Services\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface ServiceRepositoryInterface extends RepositoryInterface
{
    public function getActive();
}
