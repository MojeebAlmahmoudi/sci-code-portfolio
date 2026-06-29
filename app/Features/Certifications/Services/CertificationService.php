<?php

namespace App\Features\Certifications\Services;

use App\Core\Services\BaseService;
use App\Features\Certifications\Contracts\CertificationRepositoryInterface;

class CertificationService extends BaseService
{
    public function __construct(CertificationRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
