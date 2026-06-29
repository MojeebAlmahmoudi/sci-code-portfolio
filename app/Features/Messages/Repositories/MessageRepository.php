<?php

namespace App\Features\Messages\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Features\Messages\Contracts\MessageRepositoryInterface;
use App\Features\Messages\Models\Message;

class MessageRepository extends BaseRepository implements MessageRepositoryInterface
{
    public function __construct(Message $model)
    {
        parent::__construct($model);
    }

    public function getUnreadCount()
    {
        return $this->model->where('is_read', false)->count();
    }
}
