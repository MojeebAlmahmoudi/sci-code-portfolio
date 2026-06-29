<?php

namespace App\Features\Projects\Controllers;

use App\Features\Projects\Models\Project;
use App\Features\Projects\Requests\StoreProjectRequest;
use App\Features\Projects\Requests\UpdateProjectRequest;
use App\Features\Projects\Services\ProjectService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function __construct(private ProjectService $projectService) {}

    public function index(): Response
    {
        $projects = Project::orderBy('sort_order')->get();
        return Inertia::render('Projects/Pages/Index', [
            'projects' => $projects
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Projects/Pages/Create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $this->projectService->create($request->validated());
        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully.');
    }

    public function edit(Project $project): Response
    {
        return Inertia::render('Projects/Pages/Edit', [
            'project' => $project
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());
        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully.');
    }
    
    public function toggle(Project $project): RedirectResponse
    {
        $project->toggleStatus();
        return redirect()->back()->with('success', 'Project status updated.');
    }
}
