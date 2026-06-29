<?php

namespace App\Features\Testimonials\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Features\Testimonials\Contracts\TestimonialRepositoryInterface;
use App\Features\Testimonials\Models\Testimonial;

class TestimonialRepository extends BaseRepository implements TestimonialRepositoryInterface
{
    public function __construct(Testimonial $model)
    {
        parent::__construct($model);
    }

    public function getVisible()
    {
        return $this->model->where('is_visible', true)->orderBy('sort_order')->get();
    }
}
