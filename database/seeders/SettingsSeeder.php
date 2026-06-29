<?php

namespace Database\Seeders;

use App\Features\Settings\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General Settings
            ['key' => 'site_name', 'value' => 'Sci Code | Mojeeb', 'group' => 'general', 'type' => 'string'],
            ['key' => 'site_description', 'value' => 'A professional portfolio and CMS', 'group' => 'general', 'type' => 'string'],
            ['key' => 'contact_email', 'value' => 'contact@portfolio.com', 'group' => 'general', 'type' => 'string'],
            ['key' => 'contact_phone', 'value' => '+123456789', 'group' => 'general', 'type' => 'string'],
            ['key' => 'location', 'value' => 'New York, USA', 'group' => 'general', 'type' => 'string'],
            
            // Design Settings
            ['key' => 'primary_color', 'value' => '#6366f1', 'group' => 'design', 'type' => 'string'],
            ['key' => 'secondary_color', 'value' => '#06b6d4', 'group' => 'design', 'type' => 'string'],
            ['key' => 'dark_mode_default', 'value' => 'true', 'group' => 'design', 'type' => 'boolean'],
            
            // SEO Settings
            ['key' => 'seo_title', 'value' => 'Sci Code | Mojeeb', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'seo_keywords', 'value' => 'portfolio, cms, laravel, vue', 'group' => 'seo', 'type' => 'string'],
            
            // Social Links
            ['key' => 'social_github', 'value' => 'https://github.com', 'group' => 'social', 'type' => 'string'],
            ['key' => 'social_linkedin', 'value' => 'https://linkedin.com', 'group' => 'social', 'type' => 'string'],
            ['key' => 'social_twitter', 'value' => 'https://twitter.com', 'group' => 'social', 'type' => 'string'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
