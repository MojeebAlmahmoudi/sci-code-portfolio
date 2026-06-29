<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Features\Messages\Models\Message;
use App\Features\Messages\Mail\MessageRepliedMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MessageReplyTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_reply_to_message(): void
    {
        Mail::fake();

        // Create an admin user
        $admin = User::factory()->create();

        // Create a contact message
        $message = Message::create([
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'subject' => 'Inquiry about pricing',
            'message' => 'Hello, I want to know the pricing of your services.',
            'is_read' => false,
        ]);

        // Send a post request to the reply route
        $response = $this->actingAs($admin)->post(route('admin.messages.reply', $message), [
            'reply' => 'Hello John, our pricing starts from $500.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Reply sent successfully.');

        // Assert message details are updated in the database
        $this->assertDatabaseHas('messages', [
            'id' => $message->id,
            'reply' => 'Hello John, our pricing starts from $500.',
            'is_read' => true,
        ]);

        $this->assertNotNull($message->fresh()->replied_at);

        // Assert email was sent
        Mail::assertSent(MessageRepliedMail::class, function ($mail) use ($message) {
            return $mail->hasTo('johndoe@example.com') &&
                   $mail->contactMessage->id === $message->id;
        });
    }

    public function test_reply_requires_reply_content(): void
    {
        $admin = User::factory()->create();
        $message = Message::create([
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'subject' => 'Inquiry',
            'message' => 'Hello',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.messages.reply', $message), [
            'reply' => '', // Empty reply
        ]);

        $response->assertSessionHasErrors(['reply']);
    }
}
