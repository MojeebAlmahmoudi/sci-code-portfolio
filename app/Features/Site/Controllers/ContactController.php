<?php

namespace App\Features\Site\Controllers;

use App\Http\Controllers\Controller;
use App\Features\Messages\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $validated['status'] = 'new'; // App\Core\Enums\MessageStatus::NEW->value

        Message::create($validated);

        return redirect()->back()->with('success', 'Your message has been sent successfully.');
    }
}
