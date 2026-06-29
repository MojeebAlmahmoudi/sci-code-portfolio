<?php

namespace App\Features\Settings\Services;

use App\Core\Services\BaseService;
use App\Features\Settings\Contracts\SettingRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class SettingService extends BaseService
{
    public function __construct(SettingRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * Get a setting by key.
     */
    public function get(string $key, $default = null)
    {
        return $this->repository->getByKey($key) ?? $default;
    }

    /**
     * Update multiple settings.
     */
    public function updateSettings(array $settings): void
    {
        foreach ($settings as $key => $value) {
            $this->repository->updateByKey($key, $value);
        }
        Cache::flush(); // Flush all cached settings when mass updating
    }

    /**
     * Get settings for a specific group.
     */
    public function getGroup(string $group)
    {
        return $this->repository->getByGroup($group);
    }
}
