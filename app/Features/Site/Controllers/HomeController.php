<?php

namespace App\Features\Site\Controllers;

use App\Http\Controllers\Controller;
use App\Features\Sections\Models\Section;
use App\Features\Projects\Models\Project;
use App\Features\Skills\Models\Skill;
use App\Features\Services\Models\Service;
use App\Features\Timeline\Models\Timeline;
use App\Features\Testimonials\Models\Testimonial;
use App\Features\Blog\Models\BlogPost;
use App\Features\Settings\Models\Setting;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;

class HomeController extends Controller
{
    public function index()
    {
        // Load active sections sorted by sort_order
        $sections = Section::where('status', 'active')->orderBy('sort_order')->get()->keyBy('type');

        // Load active portfolio data based on which sections exist/are active
        $data = [
            'sections'     => $sections,
            'projects'     => Project::where('status', 'published')->orderBy('sort_order')->take(6)->get(),
            'skills'       => Skill::where('is_visible', true)->orderBy('sort_order')->get(),
            'services'     => Service::where('is_active', true)->orderBy('sort_order')->get(),
            'timeline'     => Timeline::where('is_active', true)->orderBy('start_date', 'desc')->get(),
            'testimonials' => Testimonial::where('is_visible', true)->orderBy('sort_order')->get(),
            'recentPosts'  => BlogPost::where('status', 'published')->orderBy('published_at', 'desc')->take(3)->with('category')->get(),
            'settings'     => Setting::all()->keyBy('key')->map(fn($setting) => $setting->value),
            'canLogin'     => Route::has('login'),
        ];

        return Inertia::render('Site/Home/Pages/Home', $data);
    }

    public function showService(string $slug)
    {
        $service = Service::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $settings = Setting::all()->keyBy('key')->map(fn($setting) => $setting->value);

        return Inertia::render('Services/Pages/Detail', [
            'service' => $service,
            'settings' => $settings,
        ]);
    }
}
