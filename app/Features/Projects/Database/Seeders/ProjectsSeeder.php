<?php

namespace App\Features\Projects\Database\Seeders;

use App\Features\Projects\Models\Project;
use App\Core\Enums\Status;
use Illuminate\Database\Seeder;

class ProjectsSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate existing records to avoid duplicates
        Project::truncate();

        $projects = [
            [
                'title' => [
                    'en' => 'Bagisto Open-Source Headless Commerce',
                    'ar' => 'متجر باجيستو مفتوح المصدر بدون واجهة رسومية',
                ],
                'slug' => 'bagisto-headless-commerce',
                'description' => [
                    'en' => 'A decoupled, headless e-commerce solution built on top of Laravel and Bagisto, utilizing GraphQL APIs and a Next.js frontend.',
                    'ar' => 'حل تجارة إلكترونية منفصل بدون واجهة مبني فوق Laravel و Bagisto، باستخدام واجهات برمجة تطبيقات GraphQL وواجهة Next.js.',
                ],
                'client' => 'Amana Digital Group',
                'url' => 'https://bagisto-headless-demo.example.com',
                'github_url' => 'https://github.com/mojeeb/bagisto-headless',
                'technologies' => ['Laravel', 'Bagisto', 'GraphQL', 'Next.js', 'Tailwind CSS', 'Apollo Client'],
                'image' => 'projects/bagisto-headless.png',
                'status' => Status::PUBLISHED,
                'is_featured' => true,
                'sort_order' => 1,
                'completed_at' => now()->subMonths(2),
            ],
            [
                'title' => [
                    'en' => 'AI-Powered Resume Parser & Matching Engine',
                    'ar' => 'محلل السير الذاتية ومحرك المطابقة بالذكاء الاصطناعي',
                ],
                'slug' => 'ai-resume-parser',
                'description' => [
                    'en' => 'An intelligent recruitment tool using OpenAI and LLMs to parse PDF resumes and rank candidates against job descriptions.',
                    'ar' => 'أداة توظيف ذكية تستخدم OpenAI ونماذج اللغة الكبيرة لتحليل السير الذاتية بتنسيق PDF وتصنيف المرشحين بناءً على الوصف الوظيفي.',
                ],
                'client' => 'TalentFlow Corp',
                'url' => 'https://talentflow-ai.example.com',
                'github_url' => 'https://github.com/mojeeb/ai-resume-parser',
                'technologies' => ['Laravel', 'OpenAI API', 'Python', 'Vue.js', 'Tailwind CSS', 'PostgreSQL'],
                'image' => 'projects/resume-parser.png',
                'status' => Status::PUBLISHED,
                'is_featured' => true,
                'sort_order' => 2,
                'completed_at' => now()->subMonths(4),
            ],
            [
                'title' => [
                    'en' => 'Vite-Tailwind Custom Boilerplate Engine',
                    'ar' => 'محرك قالب مخصص لـ Vite و Tailwind',
                ],
                'slug' => 'vite-tailwind-boilerplate',
                'description' => [
                    'en' => 'An optimized asset pipeline builder for Laravel projects that configures custom Tailwind themes, PostCSS, and Vite plugins automatically.',
                    'ar' => 'منشئ خط أنابيب أصول محسن لمشاريع Laravel يقوم بتهيئة سمات Tailwind المخصصة و PostCSS ومكونات Vite الإضافية تلقائياً.',
                ],
                'client' => 'Open Source Community',
                'url' => 'https://packagist.org/packages/mojeeb/laravel-vite-tailwind',
                'github_url' => 'https://github.com/mojeeb/laravel-vite-tailwind',
                'technologies' => ['Laravel', 'Vite', 'Tailwind CSS', 'Node.js', 'PostCSS'],
                'image' => 'projects/vite-tailwind.png',
                'status' => Status::PUBLISHED,
                'is_featured' => false,
                'sort_order' => 3,
                'completed_at' => now()->subMonths(6),
            ],
            [
                'title' => [
                    'en' => 'Laravel Multi-Tenant SaaS Boilerplate',
                    'ar' => 'قالب تطبيق ساس متعدد المستأجرين بلارافل',
                ],
                'slug' => 'laravel-multitenant-saas',
                'description' => [
                    'en' => 'A robust SaaS foundation featuring database-per-tenant isolation, subscription billing with Stripe, and custom domain mapping.',
                    'ar' => 'أساس قوي لتطبيق SaaS يتميز بعزل قاعدة البيانات لكل مستأجر، وفواتير الاشتراك مع Stripe، ورسم خرائط النطاق المخصص.',
                ],
                'client' => 'Apex Solutions',
                'url' => 'https://apex-saas.example.com',
                'github_url' => 'https://github.com/mojeeb/laravel-saas-boilerplate',
                'technologies' => ['Laravel', 'MySQL', 'Stripe', 'Inertia.js', 'Vue 3', 'Tailwind CSS'],
                'image' => 'projects/saas-boilerplate.png',
                'status' => Status::PUBLISHED,
                'is_featured' => true,
                'sort_order' => 4,
                'completed_at' => now()->subMonths(8),
            ],
            [
                'title' => [
                    'en' => 'Interactive Markdown Portfolio Builder',
                    'ar' => 'منشئ السير الذاتية والمحافظ التفاعلية بـ Markdown',
                ],
                'slug' => 'markdown-portfolio-builder',
                'description' => [
                    'en' => 'A developer-centric tool that generates elegant portfolios directly from GitHub markdown files with zero configuration.',
                    'ar' => 'أداة مخصصة للمطورين تقوم بإنشاء محافظ أنيقة مباشرة من ملفات markdown الخاصة بـ GitHub بدون أي إعدادات.',
                ],
                'client' => 'Personal Project',
                'url' => 'https://portfolio-builder.example.com',
                'github_url' => 'https://github.com/mojeeb/markdown-portfolio',
                'technologies' => ['Vue 3', 'Vite', 'Tailwind CSS', 'Marked.js', 'GitHub API'],
                'image' => 'projects/portfolio-builder.png',
                'status' => Status::PUBLISHED,
                'is_featured' => false,
                'sort_order' => 5,
                'completed_at' => now()->subMonths(10),
            ],
            [
                'title' => [
                    'en' => 'SQLite Database GUI Administrator',
                    'ar' => 'لوحة إدارة رسومية لقاعدة بيانات SQLite',
                ],
                'slug' => 'sqlite-gui-admin',
                'description' => [
                    'en' => 'A browser-based, light-weight client for managing SQLite databases, running SQL queries, and exporting tables in Laravel projects.',
                    'ar' => 'عميل خفيف الوزن يستند إلى المتصفح لإدارة قواعد بيانات SQLite وتشغيل استعلامات SQL وتصدير الجداول في مشاريع Laravel.',
                ],
                'client' => 'Internal Tooling',
                'url' => null,
                'github_url' => 'https://github.com/mojeeb/laravel-sqlite-admin',
                'technologies' => ['Laravel', 'Livewire', 'Alpine.js', 'SQLite', 'Tailwind CSS'],
                'image' => 'projects/sqlite-gui.png',
                'status' => Status::PUBLISHED,
                'is_featured' => false,
                'sort_order' => 6,
                'completed_at' => now()->subYear(),
            ],
            [
                'title' => [
                    'en' => 'AI Code Reviewer GitHub Action',
                    'ar' => 'إجراء مراجعة الكود بالذكاء الاصطناعي في GitHub',
                ],
                'slug' => 'ai-code-reviewer-action',
                'description' => [
                    'en' => 'A custom GitHub action that automatically triggers OpenAI code reviews on every pull request, suggesting optimizations and finding bugs.',
                    'ar' => 'إجراء مخصص لـ GitHub يقوم تلقائياً بتشغيل مراجعات الأكواد بواسطة OpenAI على كل طلب سحب، واقتراح التحسينات والعثور على الأخطاء.',
                ],
                'client' => 'Open Source Community',
                'url' => 'https://github.com/marketplace/actions/ai-code-reviewer',
                'github_url' => 'https://github.com/mojeeb/ai-reviewer-action',
                'technologies' => ['Node.js', 'GitHub Actions', 'OpenAI API', 'TypeScript'],
                'image' => 'projects/ai-action.png',
                'status' => Status::PUBLISHED,
                'is_featured' => true,
                'sort_order' => 7,
                'completed_at' => now()->subMonths(3),
            ],
            [
                'title' => [
                    'en' => 'Automated Newsletter Campaign Sender',
                    'ar' => 'مرسل حملات النشرات البريدية المؤتمتة',
                ],
                'slug' => 'automated-newsletter-sender',
                'description' => [
                    'en' => 'A background queue system that compiles and distributes personalized rich-text newsletter emails to subscribers with detailed analytics.',
                    'ar' => 'نظام قائمة انتظار في الخلفية يجمع ويوزع رسائل بريد إلكتروني مخصصة للنشرات البريدية للمشتركين مع تحليلات مفصلة.',
                ],
                'client' => 'NewsStream Group',
                'url' => 'https://newsstream.example.com',
                'github_url' => 'https://github.com/mojeeb/laravel-newsletter-queue',
                'technologies' => ['Laravel', 'Redis', 'Horizon', 'Mailgun', 'MySQL', 'Vue.js'],
                'image' => 'projects/newsletter-sender.png',
                'status' => Status::PUBLISHED,
                'is_featured' => false,
                'sort_order' => 8,
                'completed_at' => now()->subMonths(7),
            ],
            [
                'title' => [
                    'en' => 'Real-Time Server Analytics Dashboard',
                    'ar' => 'لوحة تحكم تحليلات الخادم في الوقت الفعلي',
                ],
                'slug' => 'realtime-server-analytics',
                'description' => [
                    'en' => 'A monitoring dashboard for Ubuntu servers displaying CPU, memory, and database connection metrics via WebSockets and Chart.js.',
                    'ar' => 'لوحة تحكم لمراقبة خوادم Ubuntu تعرض مقاييس المعالج والذاكرة واتصالات قاعدة البيانات عبر WebSockets و Chart.js.',
                ],
                'client' => 'CloudScale Inc',
                'url' => 'https://cloudscale.example.com',
                'github_url' => 'https://github.com/mojeeb/server-monitor',
                'technologies' => ['Laravel', 'Reverb', 'Vue 3', 'Chart.js', 'Tailwind CSS'],
                'image' => 'projects/server-monitor.png',
                'status' => Status::PUBLISHED,
                'is_featured' => true,
                'sort_order' => 9,
                'completed_at' => now()->subMonths(1),
            ],
            [
                'title' => [
                    'en' => 'Laravel Package Development Kit',
                    'ar' => 'حزمة أدوات تطوير حزم لارافل',
                ],
                'slug' => 'laravel-package-kit',
                'description' => [
                    'en' => 'A CLI tool that scaffolds custom Laravel packages with predefined testing frameworks, service providers, and GitHub Actions templates.',
                    'ar' => 'أداة سطر أوامر تقوم بإنشاء حزم لارافل مخصصة مع أطر اختبار محددة مسبقاً، ومزودي الخدمة، وقوالب GitHub Actions.',
                ],
                'client' => 'Open Source Project',
                'url' => 'https://packagist.org/packages/mojeeb/laravel-package-kit',
                'github_url' => 'https://github.com/mojeeb/laravel-package-kit',
                'technologies' => ['Laravel', 'Composer', 'PHPUnit', 'Orchestra Testbench', 'GitHub Actions'],
                'image' => 'projects/package-kit.png',
                'status' => Status::PUBLISHED,
                'is_featured' => true,
                'sort_order' => 10,
                'completed_at' => now()->subMonths(5),
            ]
        ];

        foreach ($projects as $projectData) {
            Project::create($projectData);
        }

        // Create an additional 5 random projects using the Model Factory
        Project::factory()->count(5)->create();
    }
}
