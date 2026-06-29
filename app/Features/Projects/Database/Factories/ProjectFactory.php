<?php

namespace App\Features\Projects\Database\Factories;

use App\Features\Projects\Models\Project;
use App\Core\Enums\Status;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $titleEn = $this->faker->unique()->randomElement([
            'E-Commerce API Gateway',
            'Bagisto Multi-Vendor Marketplace',
            'Vue 3 Tailwind Dashboard',
            'AI-Powered Code Refactoring Tool',
            'Laravel Multi-Tenant SaaS Platform',
            'Real-Time Chat Application',
            'SQLite Database GUI Client',
            'GitHub Automated Release Workflow',
            'Tailwind CSS UI Component Library',
            'Serverless Image Optimizer API',
            'Laravel Model Caching Package',
            'Inertia.js SSR Starter Kit',
        ]);

        $titleAr = match ($titleEn) {
            'E-Commerce API Gateway' => 'بوابة واجهة برمجة تطبيقات التجارة الإلكترونية',
            'Bagisto Multi-Vendor Marketplace' => 'سوق باجيستو متعدد البائعين',
            'Vue 3 Tailwind Dashboard' => 'لوحة تحكم Vue 3 مع Tailwind',
            'AI-Powered Code Refactoring Tool' => 'أداة إعادة هيكلة الكود بالذكاء الاصطناعي',
            'Laravel Multi-Tenant SaaS Platform' => 'منصة ساس متعددة المستأجرين بلارافل',
            'Real-Time Chat Application' => 'تطبيق دردشة في الوقت الفعلي',
            'SQLite Database GUI Client' => 'عميل واجهة مستخدم رسومية لقاعدة بيانات SQLite',
            'GitHub Automated Release Workflow' => 'سير عمل إصدارات GitHub المؤتمتة',
            'Tailwind CSS UI Component Library' => 'مكتبة مكونات واجهة المستخدم Tailwind CSS',
            'Serverless Image Optimizer API' => 'واجهة برمجة تطبيقات تحسين الصور بدون خادم',
            'Laravel Model Caching Package' => 'حزمة التخزين المؤقت لنماذج لارافل',
            'Inertia.js SSR Starter Kit' => 'حزمة بداية Inertia.js مع SSR',
            default => 'مشروع تقني مميز',
        };

        $slug = Str::slug($titleEn);

        $descriptionEn = 'A high-performance ' . strtolower($titleEn) . ' built with modern technologies to solve real-world problems efficiently.';
        $descriptionAr = 'تطبيق ' . $titleAr . ' عالي الأداء تم بناؤه باستخدام تقنيات حديثة لحل المشكلات الحقيقية بكفاءة.';

        return [
            'title' => [
                'en' => $titleEn,
                'ar' => $titleAr,
            ],
            'slug' => $slug,
            'description' => [
                'en' => $descriptionEn,
                'ar' => $descriptionAr,
            ],
            'client' => $this->faker->company(),
            'url' => $this->faker->url(),
            'github_url' => 'https://github.com/' . $this->faker->userName() . '/' . $slug,
            'technologies' => $this->faker->randomElements([
                'Laravel', 'Bagisto', 'Vue.js', 'Tailwind CSS', 'Alpine.js', 'Inertia.js', 
                'SQLite', 'PostgreSQL', 'Docker', 'OpenAI API', 'GitHub Actions', 'Redis'
            ], $this->faker->numberBetween(3, 5)),
            'image' => 'projects/' . $slug . '.png',
            'status' => $this->faker->randomElement([Status::PUBLISHED, Status::DRAFT]),
            'is_featured' => $this->faker->boolean(30),
            'sort_order' => $this->faker->numberBetween(1, 100),
            'completed_at' => $this->faker->dateTimeBetween('-2 years', 'now'),
        ];
    }

    /**
     * Indicate that the project is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Status::PUBLISHED,
        ]);
    }

    /**
     * Indicate that the project is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Status::DRAFT,
        ]);
    }

    /**
     * Indicate that the project is featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
