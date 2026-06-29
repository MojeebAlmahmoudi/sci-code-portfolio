<?php

namespace App\Core\Enums;

enum SectionType: string
{
    case HERO = 'hero';
    case ABOUT = 'about';
    case SKILLS = 'skills';
    case PROJECTS = 'projects';
    case SERVICES = 'services';
    case TIMELINE = 'timeline';
    case CERTIFICATIONS = 'certifications';
    case TESTIMONIALS = 'testimonials';
    case CONTACT = 'contact';
    case BLOG_PREVIEW = 'blog_preview';
    case STATS = 'stats';
    case CUSTOM = 'custom';

    public function label(): string
    {
        return match($this) {
            self::HERO => __('site.section.hero'),
            self::ABOUT => __('site.section.about'),
            self::SKILLS => __('site.section.skills'),
            self::PROJECTS => __('site.section.projects'),
            self::SERVICES => __('site.section.services'),
            self::TIMELINE => __('site.section.timeline'),
            self::CERTIFICATIONS => __('site.section.certifications'),
            self::TESTIMONIALS => __('site.section.testimonials'),
            self::CONTACT => __('site.section.contact'),
            self::BLOG_PREVIEW => __('site.section.blog_preview'),
            self::STATS => __('site.section.stats'),
            self::CUSTOM => __('site.section.custom'),
        };
    }
}
