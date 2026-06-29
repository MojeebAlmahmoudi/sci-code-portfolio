<?php

namespace App\Core\Enums;

enum MediaType: string
{
    case IMAGE = 'image';
    case VIDEO = 'video';
    case DOCUMENT = 'document';
    case PDF = 'pdf';
    case ICON = 'icon';

    public function label(): string
    {
        return match($this) {
            self::IMAGE => __('site.media.image'),
            self::VIDEO => __('site.media.video'),
            self::DOCUMENT => __('site.media.document'),
            self::PDF => __('site.media.pdf'),
            self::ICON => __('site.media.icon'),
        };
    }
}
