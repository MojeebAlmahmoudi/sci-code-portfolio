<?php

namespace App\Features\ActivityLog\Services;

use App\Core\Services\BaseService;
use App\Features\ActivityLog\Contracts\ActivityRepositoryInterface;

class ActivityService extends BaseService
{
    public function __construct(ActivityRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function log(string $action, ?string $modelType = null, ?int $modelId = null, ?string $description = null)
    {
        return $this->repository->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }
}
