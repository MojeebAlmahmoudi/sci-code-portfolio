<?php

use App\Features\Dashboard\Controllers\DashboardController;
use App\Features\Settings\Controllers\GeneralSettingsController;
use App\Features\Sections\Controllers\SectionController;
use App\Features\Projects\Controllers\ProjectController;
use App\Features\Skills\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Settings
    Route::get('/settings', [GeneralSettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [GeneralSettingsController::class, 'update'])->name('settings.update');
    
    // Sections
    Route::resource('sections', SectionController::class)->except(['show', 'create', 'store', 'destroy']);
    Route::post('/sections/{section}/toggle', [SectionController::class, 'toggle'])->name('sections.toggle');
    
    // Projects
    Route::resource('projects', ProjectController::class)->except(['show']);
    Route::post('/projects/{project}/toggle', [ProjectController::class, 'toggle'])->name('projects.toggle');
    
    // Skills
    Route::resource('skills', SkillController::class)->except(['create', 'show', 'edit']);
    Route::post('/skills/{skill}/toggle', [SkillController::class, 'toggle'])->name('skills.toggle');
    
    // Services
    Route::resource('services', App\Features\Services\Controllers\ServiceController::class)->except(['create', 'show', 'edit']);
    Route::post('/services/{service}/toggle', [App\Features\Services\Controllers\ServiceController::class, 'toggle'])->name('services.toggle');
    
    // Timeline
    Route::resource('timeline', App\Features\Timeline\Controllers\TimelineController::class)->except(['create', 'show', 'edit']);
    Route::post('/timeline/{timeline}/toggle', [App\Features\Timeline\Controllers\TimelineController::class, 'toggle'])->name('timeline.toggle');
    
    // Certifications
    Route::resource('certifications', App\Features\Certifications\Controllers\CertificationController::class)->except(['create', 'show', 'edit']);
    Route::post('/certifications/{certification}/toggle', [App\Features\Certifications\Controllers\CertificationController::class, 'toggle'])->name('certifications.toggle');
    
    // Testimonials
    Route::resource('testimonials', App\Features\Testimonials\Controllers\TestimonialController::class)->except(['create', 'show', 'edit']);
    Route::post('/testimonials/{testimonial}/toggle', [App\Features\Testimonials\Controllers\TestimonialController::class, 'toggle'])->name('testimonials.toggle');
    
    // Blog Categories
    Route::resource('categories', App\Features\Blog\Controllers\CategoryController::class)->except(['create', 'show', 'edit']);
    Route::post('/categories/{category}/toggle', [App\Features\Blog\Controllers\CategoryController::class, 'toggle'])->name('categories.toggle');
    
    // Blog Posts
    Route::resource('blog', App\Features\Blog\Controllers\BlogController::class)->except(['show']);
    Route::post('/blog/{blog}/toggle', [App\Features\Blog\Controllers\BlogController::class, 'toggle'])->name('blog.toggle');
    
    // Messages
    Route::get('messages', [App\Features\Messages\Controllers\MessageController::class, 'index'])->name('messages.index');
    Route::post('messages/{message}/toggle-read', [App\Features\Messages\Controllers\MessageController::class, 'toggleReadStatus'])->name('messages.toggle-read');
    Route::post('messages/{message}/reply', [App\Features\Messages\Controllers\MessageController::class, 'reply'])->name('messages.reply');
    Route::delete('messages/{message}', [App\Features\Messages\Controllers\MessageController::class, 'destroy'])->name('messages.destroy');
    
    // Newsletter
    Route::get('newsletter', [App\Features\Newsletter\Controllers\NewsletterController::class, 'index'])->name('newsletter.index');
    Route::post('newsletter/subscribers', [App\Features\Newsletter\Controllers\NewsletterController::class, 'store'])->name('newsletter.subscribers.store');
    Route::post('newsletter/subscribers/{subscriber}/toggle', [App\Features\Newsletter\Controllers\NewsletterController::class, 'toggleStatus'])->name('newsletter.subscribers.toggle');
    Route::delete('newsletter/subscribers/{subscriber}', [App\Features\Newsletter\Controllers\NewsletterController::class, 'destroy'])->name('newsletter.subscribers.destroy');
    
    // Project Requests
    Route::get('project-requests', [App\Features\ProjectRequests\Controllers\ProjectRequestController::class, 'index'])->name('project-requests.index');
    Route::get('project-requests/{projectRequest}', [App\Features\ProjectRequests\Controllers\ProjectRequestController::class, 'show'])->name('project-requests.show');
    Route::post('project-requests/{projectRequest}/reply', [App\Features\ProjectRequests\Controllers\ProjectRequestController::class, 'reply'])->name('project-requests.reply');
    Route::post('project-requests/{projectRequest}/status', [App\Features\ProjectRequests\Controllers\ProjectRequestController::class, 'updateStatus'])->name('project-requests.status');
    Route::delete('project-requests/{projectRequest}', [App\Features\ProjectRequests\Controllers\ProjectRequestController::class, 'destroy'])->name('project-requests.destroy');

    // Resources
    Route::get('resources', [App\Features\Resources\Controllers\ResourceController::class, 'adminIndex'])->name('resources.index');
    Route::post('resources', [App\Features\Resources\Controllers\ResourceController::class, 'store'])->name('resources.store');
    Route::match(['put', 'patch'], 'resources/{resource}', [App\Features\Resources\Controllers\ResourceController::class, 'update'])->name('resources.update');
    Route::post('resources/{resource}/toggle', [App\Features\Resources\Controllers\ResourceController::class, 'toggle'])->name('resources.toggle');
    Route::delete('resources/{resource}', [App\Features\Resources\Controllers\ResourceController::class, 'destroy'])->name('resources.destroy');

    // Analytics
    Route::get('analytics', [App\Features\Analytics\Controllers\AnalyticsController::class, 'index'])->name('analytics.index');
    
    // Activity Log
    Route::get('activity-log', [App\Features\ActivityLog\Controllers\ActivityController::class, 'index'])->name('activity-log.index');
    
    // Resume
    Route::get('resume', [App\Features\Resume\Controllers\ResumeController::class, 'index'])->name('resume.index');
    Route::post('resume', [App\Features\Resume\Controllers\ResumeController::class, 'store'])->name('resume.store');
    Route::post('resume/{resume}/activate', [App\Features\Resume\Controllers\ResumeController::class, 'activate'])->name('resume.activate');
    Route::delete('resume/{resume}', [App\Features\Resume\Controllers\ResumeController::class, 'destroy'])->name('resume.destroy');
});
