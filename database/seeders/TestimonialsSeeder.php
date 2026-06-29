<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestimonialsSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'client_name'  => json_encode(['en' => 'Ahmed Al-Rashid',   'ar' => 'أحمد الراشد']),
                'client_title' => json_encode(['en' => 'CEO at TechCorp',   'ar' => 'الرئيس التنفيذي في تك كورب']),
                'client_image' => null,
                'content'      => json_encode([
                    'en' => 'Outstanding work! The e-commerce platform delivered was beyond our expectations. Performance, design, and attention to detail were all top-notch.',
                    'ar' => 'عمل رائع! منصة التجارة الإلكترونية التي تم تسليمها فاقت توقعاتنا. الأداء والتصميم والاهتمام بالتفاصيل كانت كلها في أعلى مستوياتها.',
                ]),
                'rating'       => 5,
                'sort_order'   => 1,
                'is_visible'   => true,
            ],
            [
                'client_name'  => json_encode(['en' => 'Sarah Mitchell',    'ar' => 'سارة ميتشيل']),
                'client_title' => json_encode(['en' => 'Product Manager at ContentAI', 'ar' => 'مديرة المنتج في ContentAI']),
                'client_image' => null,
                'content'      => json_encode([
                    'en' => 'Delivered the AI blog platform on time and on budget. The code quality was excellent and the project was well-documented.',
                    'ar' => 'تم تسليم منصة المدونة بالذكاء الاصطناعي في الوقت المحدد وفي حدود الميزانية. جودة الكود كانت ممتازة والمشروع كان موثقاً بشكل جيد.',
                ]),
                'rating'       => 5,
                'sort_order'   => 2,
                'is_visible'   => true,
            ],
            [
                'client_name'  => json_encode(['en' => 'Khalid Al-Mutairi', 'ar' => 'خالد المطيري']),
                'client_title' => json_encode(['en' => 'Founder at StartupXY', 'ar' => 'مؤسس StartupXY']),
                'client_image' => null,
                'content'      => json_encode([
                    'en' => 'The task management app transformed how our team works. Real-time updates and the clean UI made adoption smooth for everyone.',
                    'ar' => 'تطبيق إدارة المهام غيّر طريقة عمل فريقنا. التحديثات الفورية والواجهة النظيفة جعلت التبني سلساً للجميع.',
                ]),
                'rating'       => 5,
                'sort_order'   => 3,
                'is_visible'   => true,
            ],
            [
                'client_name'  => json_encode(['en' => 'Emily Johnson',     'ar' => 'إيملي جونسون']),
                'client_title' => json_encode(['en' => 'CTO at MediCare Clinics', 'ar' => 'المدير التقني في MediCare Clinics']),
                'client_image' => null,
                'content'      => json_encode([
                    'en' => 'Very professional and highly skilled developer. The healthcare dashboard is intuitive, secure, and exactly what our clinic needed.',
                    'ar' => 'مطور محترف للغاية وماهر. لوحة إدارة الرعاية الصحية بديهية وآمنة وهي بالضبط ما احتاجته عيادتنا.',
                ]),
                'rating'       => 5,
                'sort_order'   => 4,
                'is_visible'   => true,
            ],
            [
                'client_name'  => json_encode(['en' => 'Mohammed Al-Harbi', 'ar' => 'محمد الحربي']),
                'client_title' => json_encode(['en' => 'Owner at Al-Noor Restaurant Group', 'ar' => 'مالك مجموعة مطاعم النور']),
                'client_image' => null,
                'content'      => json_encode([
                    'en' => 'The restaurant booking system increased our table turnover by 30%. Customers love the online reservations and SMS reminders.',
                    'ar' => 'نظام الحجز في المطعم زاد معدل دوران الطاولات بنسبة 30٪. العملاء يحبون الحجوزات الإلكترونية وتذكيرات SMS.',
                ]),
                'rating'       => 4,
                'sort_order'   => 5,
                'is_visible'   => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            DB::table('testimonials')->insert(array_merge($testimonial, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
