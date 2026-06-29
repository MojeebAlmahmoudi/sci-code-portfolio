<?php

namespace App\Features\Services\Controllers;

use App\Features\Services\Models\Service;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function index(): Response
    {
        $services = Service::orderBy('sort_order')->get();
        return Inertia::render('Services/Pages/Index', [
            'services' => $services
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string',
            'starting_price' => 'nullable|numeric|min:0',
            'sort_order' => 'required|integer',
            'is_active' => 'required|boolean',
        ]);
        
        Service::create($validated);
        return redirect()->back()->with('success', 'Service added successfully.');
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string',
            'starting_price' => 'nullable|numeric|min:0',
            'sort_order' => 'required|integer',
            'is_active' => 'required|boolean',
        ]);

        $service->update($validated);
        return redirect()->back()->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        return redirect()->back()->with('success', 'Service deleted successfully.');
    }
    
    public function toggle(Service $service): RedirectResponse
    {
        $service->toggleStatus();
        return redirect()->back()->with('success', 'Service status toggled.');
    }
}
