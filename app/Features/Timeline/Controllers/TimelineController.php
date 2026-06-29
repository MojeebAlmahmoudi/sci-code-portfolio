<?php

namespace App\Features\Timeline\Controllers;

use App\Features\Timeline\Models\Timeline;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TimelineController extends Controller
{
    public function index(): Response
    {
        $timelines = Timeline::orderBy('sort_order')->get();
        return Inertia::render('Timeline/Pages/Index', [
            'timelines' => $timelines
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'type' => 'required|string|in:experience,education',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_current' => 'required|boolean',
            'description' => 'nullable|string',
            'sort_order' => 'required|integer',
            'is_active' => 'required|boolean',
        ]);
        
        if ($validated['is_current']) {
            $validated['end_date'] = null;
        }
        
        Timeline::create($validated);
        return redirect()->back()->with('success', 'Timeline entry added successfully.');
    }

    public function update(Request $request, Timeline $timeline): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'type' => 'required|string|in:experience,education',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_current' => 'required|boolean',
            'description' => 'nullable|string',
            'sort_order' => 'required|integer',
            'is_active' => 'required|boolean',
        ]);

        if ($validated['is_current']) {
            $validated['end_date'] = null;
        }

        $timeline->update($validated);
        return redirect()->back()->with('success', 'Timeline entry updated successfully.');
    }

    public function destroy(Timeline $timeline): RedirectResponse
    {
        $timeline->delete();
        return redirect()->back()->with('success', 'Timeline entry deleted successfully.');
    }
    
    public function toggle(Timeline $timeline): RedirectResponse
    {
        $timeline->toggleStatus();
        return redirect()->back()->with('success', 'Timeline status toggled.');
    }
}
