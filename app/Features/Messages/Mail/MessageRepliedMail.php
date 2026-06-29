<?php

declare(strict_types=1);

namespace App\Features\Messages\Mail;

use App\Features\Messages\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MessageRepliedMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Message $contactMessage)
    {
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Re: ' . ($this->contactMessage->subject ?: 'Your message to Sci Code'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.message-reply',
            with: [
                'name' => $this->contactMessage->name,
                'originalMessage' => $this->contactMessage->message,
                'replyText' => $this->contactMessage->reply,
            ],
        );
    }
}
