<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TimelinesSeeder extends Seeder
{
    public function run(): void
    {
        $timelines = [
            // Experience
            [
                'title'      => json_encode(['en' => 'Senior Full-Stack Developer', 'ar' => 'مطور Full-Stack أول']),
                'company'    => json_encode(['en' => 'TechVision Arabia',            'ar' => 'تك فيجن العربية']),
                'type'       => 'experience',
                'start_date' => '2023-01-01',
                'end_date'   => null,
                'is_current' => true,
                'description'=> json_encode([
                    'en' => 'Leading development of enterprise web applications using Laravel and Vue.js. Mentoring junior developers and conducting code reviews.',
                    'ar' => 'قيادة تطوير تطبيقات الويب المؤسسية باستخدام Laravel و Vue.js. توجيه المطورين المبتدئين وإجراء مراجعات الكود.',
                ]),
                'sort_order' => 1,
                'is_active'  => true,
            ],
            [
                'title'      => json_encode(['en' => 'Full-Stack Developer',        'ar' => 'مطور Full-Stack']),
                'company'    => json_encode(['en' => 'Digital Craft Studio',         'ar' => 'استوديو الحرفة الرقمية']),
                'type'       => 'experience',
                'start_date' => '2021-06-01',
                'end_date'   => '2022-12-31',
                'is_current' => false,
                'description'=> json_encode([
                    'en' => 'Built and maintained SaaS products for international clients. Worked across the full stack from database design to frontend UX.',
                    'ar' => 'بناء وصيانة منتجات SaaS للعملاء الدوليين. العمل عبر كامل المكدس من تصميم قاعدة البيانات إلى UX الواجهة الأمامية.',
                ]),
                'sort_order' => 2,
                'is_active'  => true,
            ],
            [
                'title'      => json_encode(['en' => 'Junior Web Developer',        'ar' => 'مطور ويب مبتدئ']),
                'company'    => json_encode(['en' => 'Noor Solutions',               'ar' => 'نور للحلول التقنية']),
                'type'       => 'experience',
                'start_date' => '2020-02-01',
                'end_date'   => '2021-05-31',
                'is_current' => false,
                'description'=> json_encode([
                    'en' => 'Developed and maintained client websites using PHP and JavaScript. Collaborated with designers to implement pixel-perfect UIs.',
                    'ar' => 'تطوير وصيانة مواقع العملاء باستخدام PHP و JavaScript. التعاون مع المصممين لتطبيق واجهات دقيقة.',
                ]),
                'sort_order' => 3,
                'is_active'  => true,
            ],
            // Education
            [
                'title'      => json_encode(['en' => 'B.Sc. Computer Science',      'ar' => 'بكالوريوس علوم الحاسوب']),
                'company'    => json_encode(['en' => 'University of Technology',     'ar' => 'جامعة التكنولوجيا']),
                'type'       => 'education',
                'start_date' => '2016-09-01',
                'end_date'   => '2020-07-01',
                'is_current' => false,
                'description'=> json_encode([
                    'en' => 'Graduated with honors. Major in Software Engineering. Final project: AI-powered code review assistant.',
                    'ar' => 'تخرج بامتياز. تخصص هندسة البرمجيات. المشروع النهائي: مساعد مراجعة الكود بالذكاء الاصطناعي.',
                ]),
                'sort_order' => 4,
                'is_active'  => true,
            ],
            [
                'title'      => json_encode(['en' => 'Full-Stack Web Bootcamp',     'ar' => 'بوتكامب الويب الشامل']),
                'company'    => json_encode(['en' => 'CodePath Academy',             'ar' => 'أكاديمية كود باث']),
                'type'       => 'education',
                'start_date' => '2019-07-01',
                'end_date'   => '2019-12-01',
                'is_current' => false,
                'description'=> json_encode([
                    'en' => 'Intensive 6-month bootcamp covering React, Node.js, databases, and deployment best practices.',
                    'ar' => 'بوتكامب مكثف لمدة 6 أشهر يغطي React و Node.js وقواعد البيانات وأفضل ممارسات النشر.',
                ]),
                'sort_order' => 5,
                'is_active'  => true,
            ],
        ];

        foreach ($timelines as $timeline) {
            DB::table('timelines')->insert(array_merge($timeline, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
