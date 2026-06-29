<?php

namespace App\Features\Messages\Controllers;

use App\Features\Messages\Models\Message;
use App\Features\Messages\Mail\MessageRepliedMail;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    public function index(): Response
    {
        $messages = Message::orderBy('created_at', 'desc')->get();
        return Inertia::render('Messages/Pages/Index', [
            'messages' => $messages
        ]);
    }

    public function toggleReadStatus(Message $message): RedirectResponse
    {
        if ($message->is_read) {
            $message->markAsUnread();
        } else {
            $message->markAsRead();
        }
        return redirect()->back()->with('success', 'Message status updated.');
    }

    public function reply(Request $request, Message $message): RedirectResponse
    {
        $request->validate([
            'reply' => ['required', 'string', 'min:5'],
        ]);

        // Save reply in the database
        $message->update([
            'reply' => $request->input('reply'),
            'replied_at' => now(),
            'is_read' => true, // Mark it read since we responded
        ]);

        // Send reply email to the sender
        Mail::to($message->email)->send(new MessageRepliedMail($message));

        return redirect()->back()->with('success', 'Reply sent successfully.');
    }

    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();
        return redirect()->back()->with('success', 'Message deleted successfully.');
    }
}

