<?php

namespace App\Features\Resume\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface ResumeRepositoryInterface extends RepositoryInterface
{
    public function getActiveResume();
}
