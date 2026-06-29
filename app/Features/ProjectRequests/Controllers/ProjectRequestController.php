<?php

declare(strict_types=1);

namespace App\Features\ProjectRequests\Controllers;

use App\Features\ProjectRequests\Models\ProjectRequest;
use App\Features\ProjectRequests\Mail\ProjectRequestRepliedMail;
use App\Features\ProjectRequests\Requests\StoreProjectRequest;
use App\Features\ProjectRequests\Services\ProjectRequestService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class ProjectRequestController extends Controller
{
    protected ProjectRequestService $projectRequestService;

    /**
     * Injected Service constructor.
     */
    public function __construct(ProjectRequestService $projectRequestService)
    {
        $this->projectRequestService = $projectRequestService;
    }

    /**
     * Display a listing of project requests for admin.
     */
    public function index(): Response
    {
        $requests = ProjectRequest::orderBy('created_at', 'desc')->get();
        return Inertia::render('ProjectRequests/Pages/Admin/Index', [
            'projectRequests' => $requests
        ]);
    }

    /**
     * Display the details of a project request for admin.
     */
    public function show(ProjectRequest $projectRequest): Response
    {
        return Inertia::render('ProjectRequests/Pages/Admin/Show', [
            'projectRequest' => $projectRequest
        ]);
    }

    /**
     * Store a newly created project request in storage (public side).
     */
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        // Honeypot spam check
        if ($request->filled('spam_detector')) {
            Log::warning('Honeypot spam check triggered by submission.');
            return redirect()->back()->with('success', 'Your project request has been submitted successfully! We will get in touch soon.');
        }

        try {
            $this->projectRequestService->createRequest(
                $request->validated(),
                $request->file('file')
            );

            return redirect()->back()->with('success', 'Your project request has been submitted successfully! We will get in touch soon.');
        } catch (\Exception $e) {
            Log::error('Exception while storing project request: ' . $e->getMessage(), [
                'exception' => $e,
                'data' => $request->except(['file', 'spam_detector'])
            ]);

            return redirect()->back()->withInput()->with('error', 'An error occurred while saving your project request. Please try again.');
        }
    }

    /**
     * Submit an email reply to the client request.
     */
    public function reply(Request $request, ProjectRequest $projectRequest): RedirectResponse
    {
        $request->validate([
            'reply' => ['required', 'string', 'min:10'],
        ]);

        $projectRequest->update([
            'reply' => $request->input('reply'),
            'replied_at' => now(),
            'status' => 'in_discussion', // Advance status automatically
        ]);

        Mail::to($projectRequest->email)->send(new ProjectRequestRepliedMail($projectRequest));

        return redirect()->back()->with('success', 'Reply sent successfully to the client.');
    }

    /**
     * Update the status of a project request.
     */
    public function updateStatus(Request $request, ProjectRequest $projectRequest): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:pending,in_discussion,accepted,rejected'],
        ]);

        $projectRequest->updateStatus($request->input('status'));

        return redirect()->back()->with('success', 'Project request status updated successfully.');
    }

    /**
     * Remove the specified project request from storage.
     */
    public function destroy(ProjectRequest $projectRequest): RedirectResponse
    {
        if ($projectRequest->file_path) {
            Storage::disk('public')->delete($projectRequest->file_path);
        }

        $projectRequest->delete();

        return redirect()->route('admin.project-requests.index')->with('success', 'Project request deleted successfully.');
    }
}
