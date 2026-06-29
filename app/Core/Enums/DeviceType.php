<?php

namespace App\Core\Enums;

enum DeviceType: string
{
    case DESKTOP = 'desktop';
    case MOBILE = 'mobile';
    case TABLET = 'tablet';

    public function label(): string
    {
        return match($this) {
            self::DESKTOP => __('site.device.desktop'),
            self::MOBILE => __('site.device.mobile'),
            self::TABLET => __('site.device.tablet'),
        };
    }
}
