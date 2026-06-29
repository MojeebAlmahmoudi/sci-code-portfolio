<?php

namespace App\Features\Messages\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface MessageRepositoryInterface extends RepositoryInterface
{
    public function getUnreadCount();
}
