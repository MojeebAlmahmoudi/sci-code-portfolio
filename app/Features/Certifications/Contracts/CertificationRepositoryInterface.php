<?php

namespace App\Features\Certifications\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface CertificationRepositoryInterface extends RepositoryInterface
{
    public function getVisible();
}
