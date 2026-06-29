<?php

namespace App\Features\Testimonials\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface TestimonialRepositoryInterface extends RepositoryInterface
{
    public function getVisible();
}
