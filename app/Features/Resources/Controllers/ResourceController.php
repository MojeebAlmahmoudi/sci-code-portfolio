<?php

declare(strict_types=1);

namespace App\Features\Resources\Controllers;

use App\Features\Resources\Models\Resource;
use App\Features\Newsletter\Models\Subscriber;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResourceController extends Controller
{
    /**
     * Display a listing of resources for admin.
     */
    public function adminIndex(): Response
    {
        $resources = Resource::orderBy('sort_order')->get();
        return Inertia::render('Resources/Pages/Admin/Index', [
            'resources' => $resources
        ]);
    }

    /**
     * Display a listing of resources for public.
     */
    public function index(): Response
    {
        $resources = Resource::where('is_active', true)->orderBy('sort_order')->get();
        return Inertia::render('Resources/Pages/Index', [
            'resources' => $resources
        ]);
    }

    /**
     * Handle the download request.
     */
    public function download(Resource $resource, Request $request): StreamedResponse|RedirectResponse
    {
        // 1. If gated, enforce email registration
        if ($resource->is_gated) {
            $request->validate([
                'email' => ['required', 'email', 'max:255'],
                'name' => ['nullable', 'string', 'max:255'],
            ]);

            // Register subscriber if not already exists
            Subscriber::firstOrCreate(
                ['email' => $request->input('email')],
                [
                    'name' => $request->input('name'),
                    'status' => 'active',
                    'subscribed_at' => now(),
                ]
            );
        }

        // 2. Increment download metric
        $resource->incrementDownloads();

        // 3. Return file or redirect if it is an external URL
        if (filter_var($resource->file_path, FILTER_VALIDATE_URL)) {
            return redirect()->away($resource->file_path);
        }

        if (!Storage::disk('public')->exists($resource->file_path)) {
            abort(404, 'The requested file does not exist.');
        }

        return Storage::disk('public')->download($resource->file_path);
    }

    /**
     * Store a newly created resource in storage (admin).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'array'],
            'title.en' => ['required', 'string', 'max:255'],
            'title.ar' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:resources,slug'],
            'description' => ['nullable', 'array'],
            'description.en' => ['nullable', 'string'],
            'description.ar' => ['nullable', 'string'],
            'file' => ['required_without:file_url', 'nullable', 'file', 'max:51200'], // 50MB max file
            'file_url' => ['required_without:file', 'nullable', 'string', 'max:500'],
            'is_gated' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer'],
        ]);

        $filePath = $request->input('file_url');
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('resources', 'public');
        }

        // Create resource
        Resource::create([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'file_path' => $filePath,
            'is_gated' => $validated['is_gated'],
            'is_active' => $validated['is_active'],
            'sort_order' => $validated['sort_order'],
        ]);

        return redirect()->back()->with('success', 'Resource created successfully.');
    }

    /**
     * Update the resource in storage (admin).
     */
    public function update(Request $request, Resource $resource): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'array'],
            'title.en' => ['required', 'string', 'max:255'],
            'title.ar' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:resources,slug,' . $resource->id],
            'description' => ['nullable', 'array'],
            'description.en' => ['nullable', 'string'],
            'description.ar' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'max:51200'],
            'file_url' => ['nullable', 'string', 'max:500'],
            'is_gated' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer'],
        ]);

        $filePath = $resource->file_path;
        if ($request->hasFile('file')) {
            // Delete old file
            if ($resource->file_path && !filter_var($resource->file_path, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($resource->file_path);
            }
            $filePath = $request->file('file')->store('resources', 'public');
        } elseif ($request->input('file_url')) {
            $filePath = $request->input('file_url');
        }

        $resource->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'file_path' => $filePath,
            'is_gated' => $validated['is_gated'],
            'is_active' => $validated['is_active'],
            'sort_order' => $validated['sort_order'],
        ]);

        return redirect()->back()->with('success', 'Resource updated successfully.');
    }

    /**
     * Toggle the active status of a resource (admin).
     */
    public function toggle(Resource $resource): RedirectResponse
    {
        $resource->toggleStatus();
        return redirect()->back()->with('success', 'Resource status updated.');
    }

    /**
     * Remove the resource from storage (admin).
     */
    public function destroy(Resource $resource): RedirectResponse
    {
        if ($resource->file_path && !filter_var($resource->file_path, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($resource->file_path);
        }

        $resource->delete();

        return redirect()->back()->with('success', 'Resource deleted successfully.');
    }
}
