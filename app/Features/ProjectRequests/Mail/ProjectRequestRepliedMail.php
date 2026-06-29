<?php

declare(strict_types=1);

namespace App\Features\ProjectRequests\Mail;

use App\Features\ProjectRequests\Models\ProjectRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectRequestRepliedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ProjectRequest $projectRequest)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Regarding your project request: ' . $this->projectRequest->project_type,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.project-request-reply',
            with: [
                'name' => $this->projectRequest->name,
                'projectType' => $this->projectRequest->project_type,
                'budgetRange' => $this->projectRequest->budget_range,
                'originalDescription' => $this->projectRequest->description,
                'replyText' => $this->projectRequest->reply,
            ],
        );
    }
}
