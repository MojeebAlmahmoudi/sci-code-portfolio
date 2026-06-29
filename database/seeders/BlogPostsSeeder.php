<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogPostsSeeder extends Seeder
{
    public function run(): void
    {
        // Insert a category first
        $categoryId = DB::table('categories')->insertGetId([
            'name'       => json_encode(['en' => 'Development', 'ar' => 'التطوير']),
            'slug'       => 'development',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $posts = [
            [
                'category_id'  => $categoryId,
                'title'        => json_encode(['en' => 'Building a Multilingual Laravel App with Inertia.js', 'ar' => 'بناء تطبيق Laravel متعدد اللغات مع Inertia.js']),
                'slug'         => 'building-multilingual-laravel-app',
                'excerpt'      => json_encode([
                    'en' => 'Learn how to implement full Arabic/English support in a Laravel + Inertia.js + Vue.js application with persistent locale switching.',
                    'ar' => 'تعلم كيفية تطبيق دعم كامل للعربية والإنجليزية في تطبيق Laravel + Inertia.js + Vue.js مع تبديل اللغة المستمر.',
                ]),
                'content'      => json_encode([
                    'en' => '<p>Multilingual support is a crucial feature for any app targeting Arabic-speaking audiences. In this post, we dive deep into how to handle locale switching, RTL layouts, and JSON translations in a Laravel Inertia stack.</p><p>We cover middleware setup, Ziggy route helpers, and Vue i18n integration to give your users a seamless bilingual experience.</p>',
                    'ar' => '<p>دعم تعدد اللغات هو ميزة أساسية لأي تطبيق يستهدف الجمهور الناطق بالعربية. في هذا المقال، نتعمق في كيفية التعامل مع تبديل اللغة وتخطيطات RTL والترجمات JSON في مكدس Laravel Inertia.</p>',
                ]),
                'image'        => null,
                'status'       => 'published',
                'is_featured'  => true,
                'views'        => 342,
                'published_at' => now()->subDays(5),
            ],
            [
                'category_id'  => $categoryId,
                'title'        => json_encode(['en' => '10 Laravel Performance Tips You Should Know', 'ar' => '10 نصائح لتحسين أداء Laravel يجب أن تعرفها']),
                'slug'         => 'laravel-performance-tips',
                'excerpt'      => json_encode([
                    'en' => 'From query optimization and eager loading to caching strategies and queue management — these tips will supercharge your Laravel app.',
                    'ar' => 'من تحسين الاستعلامات والتحميل المسبق إلى استراتيجيات التخزين المؤقت وإدارة قوائم الانتظار — هذه النصائح ستعزز تطبيق Laravel الخاص بك.',
                ]),
                'content'      => json_encode([
                    'en' => '<p>Performance is a critical aspect of any web application. In this post, we explore 10 actionable tips to make your Laravel application significantly faster and more scalable.</p><p>Topics include N+1 query detection, Redis caching, Horizon queue workers, database indexing, and more.</p>',
                    'ar' => '<p>الأداء هو جانب حاسم في أي تطبيق ويب. في هذا المقال، نستكشف 10 نصائح عملية لجعل تطبيق Laravel الخاص بك أسرع وقابلاً للتوسع بشكل ملحوظ.</p>',
                ]),
                'image'        => null,
                'status'       => 'published',
                'is_featured'  => false,
                'views'        => 891,
                'published_at' => now()->subDays(12),
            ],
            [
                'category_id'  => $categoryId,
                'title'        => json_encode(['en' => 'Vue 3 Composition API: A Practical Guide', 'ar' => 'Composition API في Vue 3: دليل عملي']),
                'slug'         => 'vue3-composition-api-guide',
                'excerpt'      => json_encode([
                    'en' => 'Master the Vue 3 Composition API with real-world examples. Composables, reactive state, lifecycle hooks, and best practices explained.',
                    'ar' => 'أتقن Composition API في Vue 3 مع أمثلة واقعية. شرح Composables والحالة التفاعلية ودورة حياة الخطافات وأفضل الممارسات.',
                ]),
                'content'      => json_encode([
                    'en' => '<p>The Vue 3 Composition API is a game-changer for building reusable, maintainable components. This guide walks through everything from basic reactive state to advanced composables and patterns.</p>',
                    'ar' => '<p>Composition API في Vue 3 هي نقطة تحول في بناء مكونات قابلة لإعادة الاستخدام وسهلة الصيانة. هذا الدليل يأخذك عبر كل شيء من الحالة التفاعلية الأساسية إلى الـ composables المتقدمة.</p>',
                ]),
                'image'        => null,
                'status'       => 'published',
                'is_featured'  => true,
                'views'        => 567,
                'published_at' => now()->subDays(20),
            ],
        ];

        foreach ($posts as $post) {
            DB::table('blog_posts')->insert(array_merge($post, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
