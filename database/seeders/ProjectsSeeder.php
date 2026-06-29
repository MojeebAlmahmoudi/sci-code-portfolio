<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectsSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title'        => json_encode(['en' => 'E-Commerce Platform', 'ar' => 'منصة تجارة إلكترونية']),
                'slug'         => 'e-commerce-platform',
                'description'  => json_encode([
                    'en' => 'A full-featured e-commerce platform with product management, cart, orders, and payment integration using Stripe.',
                    'ar' => 'منصة تجارة إلكترونية متكاملة تشمل إدارة المنتجات والسلة والطلبات ودمج الدفع عبر Stripe.',
                ]),
                'client'       => 'TechCorp LLC',
                'url'          => 'https://example.com',
                'github_url'   => 'https://github.com/example/ecommerce',
                'technologies' => json_encode(['Laravel', 'Vue.js', 'Stripe', 'MySQL', 'Tailwind CSS']),
                'image'        => null,
                'status'       => 'published',
                'is_featured'  => true,
                'sort_order'   => 1,
                'completed_at' => '2025-03-15',
            ],
            [
                'title'        => json_encode(['en' => 'Portfolio CMS', 'ar' => 'نظام إدارة المحتوى']),
                'slug'         => 'portfolio-cms',
                'description'  => json_encode([
                    'en' => 'A modern content management system for portfolios with multilingual support, dark mode, and an elegant admin panel.',
                    'ar' => 'نظام إدارة محتوى حديث للمحافظ مع دعم متعدد اللغات والوضع المظلم ولوحة إدارة أنيقة.',
                ]),
                'client'       => 'Personal Project',
                'url'          => 'https://example.com',
                'github_url'   => 'https://github.com/example/portfolio-cms',
                'technologies' => json_encode(['Laravel', 'Inertia.js', 'Vue.js', 'SQLite', 'Pinia']),
                'image'        => null,
                'status'       => 'published',
                'is_featured'  => true,
                'sort_order'   => 2,
                'completed_at' => '2025-06-01',
            ],
            [
                'title'        => json_encode(['en' => 'Task Management App', 'ar' => 'تطبيق إدارة المهام']),
                'slug'         => 'task-management-app',
                'description'  => json_encode([
                    'en' => 'A real-time collaborative task management application with boards, sprints, and team notifications.',
                    'ar' => 'تطبيق إدارة مهام تعاوني في الوقت الفعلي مع اللوحات والسبرينتات وإشعارات الفريق.',
                ]),
                'client'       => 'StartupXY',
                'url'          => 'https://example.com',
                'github_url'   => 'https://github.com/example/taskapp',
                'technologies' => json_encode(['Vue.js', 'Node.js', 'Socket.io', 'PostgreSQL']),
                'image'        => null,
                'status'       => 'published',
                'is_featured'  => false,
                'sort_order'   => 3,
                'completed_at' => '2024-11-20',
            ],
            [
                'title'        => json_encode(['en' => 'Restaurant Booking System', 'ar' => 'نظام حجز المطعم']),
                'slug'         => 'restaurant-booking-system',
                'description'  => json_encode([
                    'en' => 'An online reservation system for restaurants with table management, SMS reminders, and a kitchen display dashboard.',
                    'ar' => 'نظام حجوزات إلكتروني للمطاعم مع إدارة الطاولات وتذكيرات SMS ولوحة عرض للمطبخ.',
                ]),
                'client'       => 'Al-Noor Restaurant Group',
                'url'          => 'https://example.com',
                'github_url'   => null,
                'technologies' => json_encode(['Laravel', 'Livewire', 'Alpine.js', 'Twilio', 'MySQL']),
                'image'        => null,
                'status'       => 'published',
                'is_featured'  => false,
                'sort_order'   => 4,
                'completed_at' => '2024-08-10',
            ],
            [
                'title'        => json_encode(['en' => 'AI Blog Generator', 'ar' => 'مولّد مدونات بالذكاء الاصطناعي']),
                'slug'         => 'ai-blog-generator',
                'description'  => json_encode([
                    'en' => 'A SaaS tool that leverages GPT-4 to auto-generate SEO-optimized blog posts with scheduling and analytics.',
                    'ar' => 'أداة SaaS تستخدم GPT-4 لإنشاء مقالات مدونة محسّنة لمحركات البحث تلقائياً مع جدولة وتحليلات.',
                ]),
                'client'       => 'ContentAI Ltd.',
                'url'          => 'https://example.com',
                'github_url'   => 'https://github.com/example/ai-blog',
                'technologies' => json_encode(['Laravel', 'OpenAI API', 'Vue.js', 'Redis', 'Horizon']),
                'image'        => null,
                'status'       => 'published',
                'is_featured'  => true,
                'sort_order'   => 5,
                'completed_at' => '2025-01-28',
            ],
            [
                'title'        => json_encode(['en' => 'Healthcare Dashboard', 'ar' => 'لوحة إدارة الرعاية الصحية']),
                'slug'         => 'healthcare-dashboard',
                'description'  => json_encode([
                    'en' => 'A patient management dashboard for clinics with appointment scheduling, medical records, and billing.',
                    'ar' => 'لوحة إدارة مرضى للعيادات مع جدولة المواعيد والسجلات الطبية والفوترة.',
                ]),
                'client'       => 'MediCare Clinics',
                'url'          => null,
                'github_url'   => null,
                'technologies' => json_encode(['Laravel', 'Vue.js', 'Chart.js', 'MySQL', 'FPDF']),
                'image'        => null,
                'status'       => 'published',
                'is_featured'  => false,
                'sort_order'   => 6,
                'completed_at' => '2024-05-30',
            ],
        ];

        foreach ($projects as $project) {
            DB::table('projects')->insert(array_merge($project, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
