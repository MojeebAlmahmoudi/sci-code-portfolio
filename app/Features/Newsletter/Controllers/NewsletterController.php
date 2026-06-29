<?php

namespace App\Features\Newsletter\Controllers;

use App\Features\Newsletter\Models\Subscriber;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NewsletterController extends Controller
{
    public function index(): Response
    {
        $subscribers = Subscriber::orderBy('created_at', 'desc')->get();
        return Inertia::render('Newsletter/Pages/Index', [
            'subscribers' => $subscribers
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:subscribers,email',
            'name' => 'nullable|string|max:255',
        ]);
        
        Subscriber::create($validated);
        return redirect()->back()->with('success', 'Subscriber added successfully.');
    }

    public function toggleStatus(Subscriber $subscriber): RedirectResponse
    {
        if ($subscriber->status === 'active') {
            $subscriber->unsubscribe();
        } else {
            $subscriber->update(['status' => 'active', 'unsubscribed_at' => null]);
        }
        return redirect()->back()->with('success', 'Subscriber status updated.');
    }

    public function destroy(Subscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();
        return redirect()->back()->with('success', 'Subscriber deleted successfully.');
    }
}
