<?php

namespace App\Features\Site\Controllers;

use App\Http\Controllers\Controller;
use App\Features\Newsletter\Models\Subscriber;
use Illuminate\Http\Request;

class NewsletterSubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:subscribers,email',
        ]);
        
        Subscriber::create($validated);

        return redirect()->back()->with('success', 'Thank you for subscribing!');
    }
}
