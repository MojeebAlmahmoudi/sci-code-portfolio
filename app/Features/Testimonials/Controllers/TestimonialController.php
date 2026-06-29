<?php

namespace App\Features\Testimonials\Controllers;

use App\Features\Testimonials\Models\Testimonial;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TestimonialController extends Controller
{
    public function index(): Response
    {
        $testimonials = Testimonial::orderBy('sort_order')->get();
        return Inertia::render('Testimonials/Pages/Index', [
            'testimonials' => $testimonials
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_title' => 'nullable|string|max:255',
            'client_image' => 'nullable|string',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'sort_order' => 'required|integer',
            'is_visible' => 'required|boolean',
        ]);
        
        Testimonial::create($validated);
        return redirect()->back()->with('success', 'Testimonial added successfully.');
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_title' => 'nullable|string|max:255',
            'client_image' => 'nullable|string',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'sort_order' => 'required|integer',
            'is_visible' => 'required|boolean',
        ]);

        $testimonial->update($validated);
        return redirect()->back()->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();
        return redirect()->back()->with('success', 'Testimonial deleted successfully.');
    }
    
    public function toggle(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->toggleVisibility();
        return redirect()->back()->with('success', 'Testimonial visibility toggled.');
    }
}
