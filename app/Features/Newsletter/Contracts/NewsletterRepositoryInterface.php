<?php

namespace App\Features\Newsletter\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface NewsletterRepositoryInterface extends RepositoryInterface
{
    public function getActiveSubscribers();
    public function getCampaigns();
}
