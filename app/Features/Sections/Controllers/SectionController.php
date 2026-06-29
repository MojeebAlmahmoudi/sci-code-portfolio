<?php

namespace App\Features\Sections\Controllers;

use App\Features\Sections\Models\Section;
use App\Features\Sections\Requests\UpdateSectionRequest;
use App\Features\Sections\Services\SectionService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SectionController extends Controller
{
    public function __construct(private SectionService $sectionService) {}

    public function index(): Response
    {
        // Using eloquent directly for admin listing to include inactive ones
        $sections = Section::orderBy('sort_order')->get();

        return Inertia::render('Sections/Pages/Index', [
            'sections' => $sections
        ]);
    }

    public function edit(Section $section): Response
    {
        return Inertia::render('Sections/Pages/Edit', [
            'section' => $section
        ]);
    }

    public function update(UpdateSectionRequest $request, Section $section): RedirectResponse
    {
        $data = $request->validated();
        
        // Handle image deletion if requested
        if ($request->input('delete_image') === true || $request->input('delete_image') === 'true') {
            if ($section->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($section->image);
            }
            $data['image'] = null;
        }

        // Handle safe image upload
        if ($request->hasFile('image')) {
            $newPath = $request->file('image')->store('sections', 'public');
            if ($newPath) {
                $oldImage = $section->image;
                $data['image'] = $newPath;
                
                $section->update($data);
                
                // Delete old image only after successful update
                if ($oldImage && $oldImage !== $newPath) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($oldImage);
                }
            }
        } else {
            $section->update($data);
        }

        return redirect()->route('admin.sections.index')->with('success', 'Section updated successfully.');
    }
    
    public function toggle(Section $section): RedirectResponse
    {
        $section->toggleStatus();
        
        return redirect()->back()->with('success', 'Section status updated.');
    }
}
