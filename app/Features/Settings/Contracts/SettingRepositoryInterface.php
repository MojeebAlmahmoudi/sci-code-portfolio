<?php

namespace App\Features\Settings\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface SettingRepositoryInterface extends RepositoryInterface
{
    /**
     * Get setting by key.
     */
    public function getByKey(string $key);

    /**
     * Update setting by key.
     */
    public function updateByKey(string $key, $value): bool;

    /**
     * Get settings by group.
     */
    public function getByGroup(string $group);
}
