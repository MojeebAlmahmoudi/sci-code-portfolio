<?php

namespace App\Core\Enums;

enum Status: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case DRAFT = 'draft';
    case PUBLISHED = 'published';

    public function label(): string
    {
        return match($this) {
            self::ACTIVE => __('site.status.active'),
            self::INACTIVE => __('site.status.inactive'),
            self::DRAFT => __('site.status.draft'),
            self::PUBLISHED => __('site.status.published'),
        };
    }
}
