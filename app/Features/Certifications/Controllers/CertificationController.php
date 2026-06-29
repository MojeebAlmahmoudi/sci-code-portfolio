<?php

namespace App\Features\Certifications\Controllers;

use App\Features\Certifications\Models\Certification;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CertificationController extends Controller
{
    public function index(): Response
    {
        $certifications = Certification::orderBy('sort_order')->get();
        return Inertia::render('Certifications/Pages/Index', [
            'certifications' => $certifications
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'organization' => 'required|string|max:255',
            'issue_date' => 'required|date',
            'expiration_date' => 'nullable|date|after:issue_date',
            'credential_id' => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:255',
            'image' => 'nullable|string',
            'sort_order' => 'required|integer',
            'is_visible' => 'required|boolean',
        ]);
        
        Certification::create($validated);
        return redirect()->back()->with('success', 'Certification added successfully.');
    }

    public function update(Request $request, Certification $certification): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'organization' => 'required|string|max:255',
            'issue_date' => 'required|date',
            'expiration_date' => 'nullable|date|after:issue_date',
            'credential_id' => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:255',
            'image' => 'nullable|string',
            'sort_order' => 'required|integer',
            'is_visible' => 'required|boolean',
        ]);

        $certification->update($validated);
        return redirect()->back()->with('success', 'Certification updated successfully.');
    }

    public function destroy(Certification $certification): RedirectResponse
    {
        $certification->delete();
        return redirect()->back()->with('success', 'Certification deleted successfully.');
    }
    
    public function toggle(Certification $certification): RedirectResponse
    {
        $certification->toggleVisibility();
        return redirect()->back()->with('success', 'Certification visibility toggled.');
    }
}
