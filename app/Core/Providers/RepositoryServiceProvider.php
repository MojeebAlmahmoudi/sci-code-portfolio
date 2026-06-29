<?php

namespace App\Core\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Settings
        $this->app->bind(
            \App\Features\Settings\Contracts\SettingRepositoryInterface::class,
            \App\Features\Settings\Repositories\SettingRepository::class
        );
        
        // Sections
        $this->app->bind(
            \App\Features\Sections\Contracts\SectionRepositoryInterface::class,
            \App\Features\Sections\Repositories\SectionRepository::class
        );
        
        // Projects
        $this->app->bind(
            \App\Features\Projects\Contracts\ProjectRepositoryInterface::class,
            \App\Features\Projects\Repositories\ProjectRepository::class
        );
        
        // Skills
        $this->app->bind(
            \App\Features\Skills\Contracts\SkillRepositoryInterface::class,
            \App\Features\Skills\Repositories\SkillRepository::class
        );
        
        // Services
        $this->app->bind(
            \App\Features\Services\Contracts\ServiceRepositoryInterface::class,
            \App\Features\Services\Repositories\ServiceRepository::class
        );
        
        // Timeline
        $this->app->bind(
            \App\Features\Timeline\Contracts\TimelineRepositoryInterface::class,
            \App\Features\Timeline\Repositories\TimelineRepository::class
        );
        
        // Certifications
        $this->app->bind(
            \App\Features\Certifications\Contracts\CertificationRepositoryInterface::class,
            \App\Features\Certifications\Repositories\CertificationRepository::class
        );
        
        // Testimonials
        $this->app->bind(
            \App\Features\Testimonials\Contracts\TestimonialRepositoryInterface::class,
            \App\Features\Testimonials\Repositories\TestimonialRepository::class
        );
        
        // Blog Categories
        $this->app->bind(
            \App\Features\Blog\Contracts\CategoryRepositoryInterface::class,
            \App\Features\Blog\Repositories\CategoryRepository::class
        );
        
        // Blog Posts
        $this->app->bind(
            \App\Features\Blog\Contracts\BlogRepositoryInterface::class,
            \App\Features\Blog\Repositories\BlogRepository::class
        );
        
        // Messages
        $this->app->bind(
            \App\Features\Messages\Contracts\MessageRepositoryInterface::class,
            \App\Features\Messages\Repositories\MessageRepository::class
        );
        
        // Newsletter
        $this->app->bind(
            \App\Features\Newsletter\Contracts\NewsletterRepositoryInterface::class,
            \App\Features\Newsletter\Repositories\NewsletterRepository::class
        );
        
        // Analytics
        $this->app->bind(
            \App\Features\Analytics\Contracts\AnalyticsRepositoryInterface::class,
            \App\Features\Analytics\Repositories\AnalyticsRepository::class
        );
        
        // Activity Log
        $this->app->bind(
            \App\Features\ActivityLog\Contracts\ActivityRepositoryInterface::class,
            \App\Features\ActivityLog\Repositories\ActivityRepository::class
        );
        
        // Resume
        $this->app->bind(
            \App\Features\Resume\Contracts\ResumeRepositoryInterface::class,
            \App\Features\Resume\Repositories\ResumeRepository::class
        );

        // Project Requests
        $this->app->bind(
            \App\Features\ProjectRequests\Repositories\ProjectRequestRepositoryInterface::class,
            \App\Features\ProjectRequests\Repositories\ProjectRequestRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
