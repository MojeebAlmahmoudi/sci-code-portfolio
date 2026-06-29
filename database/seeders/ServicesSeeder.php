<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title'         => json_encode(['en' => 'Web Development',       'ar' => 'تطوير المواقع']),
                'description'   => json_encode([
                    'en' => 'Custom, high-performance web applications built with Laravel, Vue.js, and modern frameworks. From landing pages to complex SaaS platforms.',
                    'ar' => 'تطبيقات ويب مخصصة وعالية الأداء مبنية باستخدام Laravel و Vue.js والأطر الحديثة. من صفحات الهبوط إلى منصات SaaS المعقدة.',
                ]),
                'icon'          => '🌐',
                'starting_price'=> 500.00,
                'sort_order'    => 1,
                'is_active'     => true,
            ],
            [
                'title'         => json_encode(['en' => 'Mobile App Development', 'ar' => 'تطوير تطبيقات الجوال']),
                'description'   => json_encode([
                    'en' => 'Cross-platform mobile apps for iOS and Android using React Native. Clean UI, smooth performance, and seamless API integration.',
                    'ar' => 'تطبيقات جوال لـ iOS و Android باستخدام React Native. واجهة نظيفة وأداء سلس ودمج سلس مع API.',
                ]),
                'icon'          => '📱',
                'starting_price'=> 800.00,
                'sort_order'    => 2,
                'is_active'     => true,
            ],
            [
                'title'         => json_encode(['en' => 'UI/UX Design',           'ar' => 'تصميم UI/UX']),
                'description'   => json_encode([
                    'en' => 'Stunning, user-centric designs crafted in Figma. From wireframes to interactive prototypes, I bring your vision to life.',
                    'ar' => 'تصاميم رائعة تمحورت حول المستخدم باستخدام Figma. من النماذج الأولية إلى النماذج التفاعلية.',
                ]),
                'icon'          => '🎨',
                'starting_price'=> 300.00,
                'sort_order'    => 3,
                'is_active'     => true,
            ],
            [
                'title'         => json_encode(['en' => 'API Development & Integration', 'ar' => 'تطوير ودمج API']),
                'description'   => json_encode([
                    'en' => 'RESTful and GraphQL API design, development, and third-party integrations. Payment gateways, social logins, maps, and more.',
                    'ar' => 'تصميم وتطوير RESTful و GraphQL API ودمج أطراف ثالثة. بوابات الدفع وتسجيل الدخول الاجتماعي والخرائط وغيرها.',
                ]),
                'icon'          => '🔌',
                'starting_price'=> 400.00,
                'sort_order'    => 4,
                'is_active'     => true,
            ],
            [
                'title'         => json_encode(['en' => 'Database Design & Optimization', 'ar' => 'تصميم وتحسين قواعد البيانات']),
                'description'   => json_encode([
                    'en' => 'Efficient database schema design, query optimization, and migration strategies for MySQL, PostgreSQL, and SQLite.',
                    'ar' => 'تصميم مخططات قواعد البيانات وتحسين الاستعلامات واستراتيجيات الترحيل لـ MySQL و PostgreSQL و SQLite.',
                ]),
                'icon'          => '🗄️',
                'starting_price'=> 250.00,
                'sort_order'    => 5,
                'is_active'     => true,
            ],
            [
                'title'         => json_encode(['en' => 'Technical Consulting',   'ar' => 'الاستشارات التقنية']),
                'description'   => json_encode([
                    'en' => 'Expert advice on architecture decisions, tech stack selection, code reviews, and scaling strategies for your product.',
                    'ar' => 'مشورة خبيرة في قرارات البنية واختيار المكدس التقني ومراجعات الكود واستراتيجيات التوسع لمنتجك.',
                ]),
                'icon'          => '💡',
                'starting_price'=> 100.00,
                'sort_order'    => 6,
                'is_active'     => true,
            ],
        ];

        foreach ($services as $service) {
            DB::table('services')->insert(array_merge($service, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
