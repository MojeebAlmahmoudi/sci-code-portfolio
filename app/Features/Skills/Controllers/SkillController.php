<?php

namespace App\Features\Skills\Controllers;

use App\Features\Skills\Models\Skill;
use App\Features\Skills\Services\SkillService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SkillController extends Controller
{
    public function index(): Response
    {
        $skills = Skill::orderBy('sort_order')->get();
        return Inertia::render('Skills/Pages/Index', [
            'skills' => $skills
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'proficiency' => 'required|integer|min:0|max:100',
            'icon' => 'nullable|string',
            'color' => 'nullable|string',
            'sort_order' => 'required|integer',
            'is_visible' => 'required|boolean',
        ]);
        
        Skill::create($validated);
        return redirect()->back()->with('success', 'Skill added successfully.');
    }

    public function update(Request $request, Skill $skill): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'proficiency' => 'required|integer|min:0|max:100',
            'icon' => 'nullable|string',
            'color' => 'nullable|string',
            'sort_order' => 'required|integer',
            'is_visible' => 'required|boolean',
        ]);

        $skill->update($validated);
        return redirect()->back()->with('success', 'Skill updated successfully.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $skill->delete();
        return redirect()->back()->with('success', 'Skill deleted successfully.');
    }
    
    public function toggle(Skill $skill): RedirectResponse
    {
        $skill->toggleVisibility();
        return redirect()->back()->with('success', 'Skill visibility toggled.');
    }
}
