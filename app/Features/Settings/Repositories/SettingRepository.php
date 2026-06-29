<?php

namespace App\Features\Settings\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Features\Settings\Contracts\SettingRepositoryInterface;
use App\Features\Settings\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingRepository extends BaseRepository implements SettingRepositoryInterface
{
    public function __construct(Setting $model)
    {
        parent::__construct($model);
    }

    public function getByKey(string $key)
    {
        return Cache::rememberForever("setting.{$key}", function () use ($key) {
            return $this->model->where('key', $key)->first()?->parsed_value;
        });
    }

    public function updateByKey(string $key, $value): bool
    {
        $setting = $this->model->where('key', $key)->first();
        if ($setting) {
            $setting->update(['value' => is_array($value) ? json_encode($value) : $value]);
            Cache::forget("setting.{$key}");
            return true;
        }
        return false;
    }

    public function getByGroup(string $group)
    {
        return Cache::rememberForever("settings.group.{$group}", function () use ($group) {
            return $this->model->where('group', $group)->get()->pluck('parsed_value', 'key')->toArray();
        });
    }
}
