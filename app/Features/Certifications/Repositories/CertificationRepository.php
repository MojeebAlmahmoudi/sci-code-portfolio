<?php

namespace App\Features\Certifications\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Features\Certifications\Contracts\CertificationRepositoryInterface;
use App\Features\Certifications\Models\Certification;

class CertificationRepository extends BaseRepository implements CertificationRepositoryInterface
{
    public function __construct(Certification $model)
    {
        parent::__construct($model);
    }

    public function getVisible()
    {
        return $this->model->where('is_visible', true)->orderBy('sort_order')->get();
    }
}
