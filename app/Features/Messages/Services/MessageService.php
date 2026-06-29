<?php

namespace App\Features\Messages\Services;

use App\Core\Services\BaseService;
use App\Features\Messages\Contracts\MessageRepositoryInterface;

class MessageService extends BaseService
{
    public function __construct(MessageRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
