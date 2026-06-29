<?php

namespace App\Features\Newsletter\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Features\Newsletter\Contracts\NewsletterRepositoryInterface;
use App\Features\Newsletter\Models\Subscriber;
use App\Features\Newsletter\Models\Campaign;

class NewsletterRepository extends BaseRepository implements NewsletterRepositoryInterface
{
    public function __construct(Subscriber $model)
    {
        parent::__construct($model);
    }

    public function getActiveSubscribers()
    {
        return $this->model->where('status', 'active')->get();
    }

    public function getCampaigns()
    {
        return Campaign::latest('created_at')->get();
    }
}
