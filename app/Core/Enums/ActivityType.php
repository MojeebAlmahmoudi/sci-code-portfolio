<?php

namespace App\Core\Enums;

enum ActivityType: string
{
    case LOGIN = 'login';
    case LOGOUT = 'logout';
    case CREATE = 'create';
    case UPDATE = 'update';
    case DELETE = 'delete';
    case UPLOAD = 'upload';
    case SETTINGS = 'settings';

    public function label(): string
    {
        return match($this) {
            self::LOGIN => __('site.activity.login'),
            self::LOGOUT => __('site.activity.logout'),
            self::CREATE => __('site.activity.create'),
            self::UPDATE => __('site.activity.update'),
            self::DELETE => __('site.activity.delete'),
            self::UPLOAD => __('site.activity.upload'),
            self::SETTINGS => __('site.activity.settings'),
        };
    }
}
