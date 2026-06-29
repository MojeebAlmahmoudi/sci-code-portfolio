<?php

namespace App\Features\Newsletter\Services;

use App\Core\Services\BaseService;
use App\Features\Newsletter\Contracts\NewsletterRepositoryInterface;

class NewsletterService extends BaseService
{
    public function __construct(NewsletterRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
