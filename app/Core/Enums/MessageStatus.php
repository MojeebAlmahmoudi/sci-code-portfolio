<?php

namespace App\Core\Enums;

enum MessageStatus: string
{
    case NEW = 'new';
    case READ = 'read';
    case ARCHIVED = 'archived';
    case SPAM = 'spam';
    case REPLIED = 'replied';

    public function label(): string
    {
        return match($this) {
            self::NEW => __('site.message.new'),
            self::READ => __('site.message.read'),
            self::ARCHIVED => __('site.message.archived'),
            self::SPAM => __('site.message.spam'),
            self::REPLIED => __('site.message.replied'),
        };
    }
}
