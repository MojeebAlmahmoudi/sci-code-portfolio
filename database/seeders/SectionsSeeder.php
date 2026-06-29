<?php

namespace Database\Seeders;

use App\Features\Sections\Models\Section;
use Illuminate\Database\Seeder;

class SectionsSeeder extends Seeder
{
    public function run(): void
    {
        \Illuminate\Support\Facades\DB::table('sections')->truncate();

        $sections = [
            [
                'title' => json_encode(['en' => 'Hero', 'ar' => 'البداية']),
                'slug' => 'hero',
                'type' => 'hero',
                'content' => json_encode([
                    'en' => 'Building Digital Experiences That Matter.',
                    'ar' => 'بناء تجارب رقمية تترك أثراً ملموساً.'
                ]),
                'sort_order' => 1,
                'status' => 'active',
                'settings' => json_encode([
                    'subtitle' => 'Full Stack Developer & UI/UX Designer',
                    'cta_text' => 'View My Work',
                    'cta_link' => '#projects'
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => json_encode(['en' => 'About Me', 'ar' => 'من أنا']),
                'slug' => 'about',
                'type' => 'about',
                'content' => json_encode([
                    'en' => 'I am a passionate developer with expertise in building modern web applications using Laravel, Vue.js, and TailwindCSS.',
                    'ar' => 'أنا مطور برمجيات شغوف لدي خبرة واسعة في بناء تطبيقات الويب الحديثة باستخدام Laravel و Vue.js و TailwindCSS.'
                ]),
                'sort_order' => 2,
                'status' => 'active',
                'settings' => json_encode([
                    'image' => null,
                    'years_experience' => '5+',
                    'completed_projects' => '50+'
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => json_encode(['en' => 'My Skills', 'ar' => 'مهاراتي التقنية']),
                'slug' => 'skills',
                'type' => 'skills',
                'content' => json_encode([
                    'en' => 'Technologies I work with.',
                    'ar' => 'التقنيات وأدوات التطوير التي أعمل بها.'
                ]),
                'sort_order' => 3,
                'status' => 'active',
                'settings' => json_encode([
                    'show_percentages' => true
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => json_encode(['en' => 'Recent Projects', 'ar' => 'أعمالي الأخيرة']),
                'slug' => 'projects',
                'type' => 'projects',
                'content' => json_encode([
                    'en' => 'Some of my recent work.',
                    'ar' => 'مجموعة من أعمالي وأنظمتي البرمجية الأخيرة.'
                ]),
                'sort_order' => 4,
                'status' => 'active',
                'settings' => json_encode([
                    'limit' => 6,
                    'layout' => 'grid'
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => json_encode(['en' => 'Contact Me', 'ar' => 'اتصل بي']),
                'slug' => 'contact',
                'type' => 'contact',
                'content' => json_encode([
                    'en' => "Let's work together.",
                    'ar' => 'دعنا نعمل معاً لنصنع شيئاً رائعاً.'
                ]),
                'sort_order' => 5,
                'status' => 'active',
                'settings' => json_encode([
                    'show_map' => false,
                    'form_enabled' => true
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($sections as $section) {
            \Illuminate\Support\Facades\DB::table('sections')->insert($section);
        }
    }
}
