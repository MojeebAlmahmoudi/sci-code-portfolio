<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Features\Site\Controllers\HomeController;
use App\Features\Site\Controllers\ContactController;
use App\Features\Site\Controllers\NewsletterSubscriptionController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/subscribe', [NewsletterSubscriptionController::class, 'store'])->name('newsletter.subscribe');

// Services Detail
Route::get('/services/{slug}', [HomeController::class, 'showService'])->name('services.show');

// Tech Stack
Route::get('/tech-stack', function () {
    $settings = \App\Features\Settings\Models\Setting::all()->keyBy('key')->map(fn($setting) => $setting->value);
    return Inertia::render('Site/Home/Pages/TechStack', [
        'settings' => $settings
    ]);
})->name('tech-stack');

// Project Request (Start a Project)
Route::get('/start-a-project', function () {
    $settings = \App\Features\Settings\Models\Setting::all()->keyBy('key')->map(fn($setting) => $setting->value);
    return Inertia::render('ProjectRequests/Pages/StartProject', [
        'settings' => $settings
    ]);
})->name('start-project');
Route::post('/start-a-project', [App\Features\ProjectRequests\Controllers\ProjectRequestController::class, 'store'])
    ->middleware('throttle:3,1')
    ->name('project-requests.store');

// Resources (Lead Magnet)
Route::get('/resources', [App\Features\Resources\Controllers\ResourceController::class, 'index'])->name('resources.index');
Route::post('/resources/{resource}/download', [App\Features\Resources\Controllers\ResourceController::class, 'download'])->name('resources.download');

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/locale', function (\Illuminate\Http\Request $request) {
    $request->validate(['locale' => 'required|in:ar,en']);
    session()->put('locale', $request->locale);
    return redirect()->back();
})->name('locale.switch');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
