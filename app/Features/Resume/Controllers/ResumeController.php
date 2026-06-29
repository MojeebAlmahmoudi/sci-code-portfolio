<?php

namespace App\Features\Resume\Controllers;

use App\Features\Resume\Models\Resume;
use App\Features\Resume\Services\ResumeService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ResumeController extends Controller
{
    protected $service;

    public function __construct(ResumeService $service)
    {
        $this->service = $service;
    }

    public function index(): Response
    {
        $resumes = Resume::latest('created_at')->get();

        return Inertia::render('Resume/Pages/Index', [
            'resumes' => $resumes
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'file' => 'required|file|mimes:pdf|max:5120', // Max 5MB PDF
        ]);

        $this->service->uploadResume($request->file('file'), $request->title);

        return redirect()->back()->with('success', 'Resume uploaded successfully.');
    }

    public function activate(Resume $resume): RedirectResponse
    {
        $resume->activate();
        return redirect()->back()->with('success', 'Resume activated successfully.');
    }

    public function destroy(Resume $resume): RedirectResponse
    {
        if (Storage::disk('public')->exists($resume->file_path)) {
            Storage::disk('public')->delete($resume->file_path);
        }
        $resume->delete();

        return redirect()->back()->with('success', 'Resume deleted successfully.');
    }
}
