<?php

namespace App\Features\Testimonials\Services;

use App\Core\Services\BaseService;
use App\Features\Testimonials\Contracts\TestimonialRepositoryInterface;

class TestimonialService extends BaseService
{
    public function __construct(TestimonialRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
