<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Features\ProjectRequests\Models\ProjectRequest;
use App\Features\ProjectRequests\Mail\ProjectRequestRepliedMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_submit_project_request(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('brief.pdf', 500);

        $response = $this->post(route('project-requests.store'), [
            'name' => 'John Client',
            'email' => 'client@company.com',
            'phone' => '+1555123456',
            'company' => 'Innovate Corp',
            'project_type' => 'Web Development',
            'budget_range' => '$5,000 - $10,000',
            'deadline' => now()->addMonths(2)->format('Y-m-d'),
            'description' => 'A large enterprise web platform for managing logistics.',
            'file' => $file,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Assert database record exists
        $this->assertDatabaseHas('project_requests', [
            'name' => 'John Client',
            'email' => 'client@company.com',
            'project_type' => 'Web Development',
            'budget_range' => '$5,000 - $10,000',
            'status' => 'pending',
        ]);

        $request = ProjectRequest::first();
        $this->assertNotNull($request->file_path);
        Storage::disk('public')->assertExists($request->file_path);
    }

    public function test_admin_can_view_project_requests(): void
    {
        $admin = User::factory()->create();
        $projectRequest = ProjectRequest::create([
            'name' => 'Client',
            'email' => 'client@test.com',
            'project_type' => 'Custom Systems',
            'budget_range' => '$10,000+',
            'description' => 'A custom ERP system for inventory tracking.',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.project-requests.index'));
        $response->assertStatus(200);

        $response = $this->actingAs($admin)->get(route('admin.project-requests.show', $projectRequest));
        $response->assertStatus(200);
    }

    public function test_admin_can_reply_to_project_request(): void
    {
        Mail::fake();

        $admin = User::factory()->create();
        $projectRequest = ProjectRequest::create([
            'name' => 'Bob Client',
            'email' => 'bob@client.com',
            'project_type' => 'AI Integration',
            'budget_range' => '$5,000 - $10,000',
            'description' => 'Integrate LLMs with our support desk.',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.project-requests.reply', $projectRequest), [
            'reply' => 'Hello Bob, we can definitely build this integration. Let\'s discuss tomorrow.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('project_requests', [
            'id' => $projectRequest->id,
            'reply' => 'Hello Bob, we can definitely build this integration. Let\'s discuss tomorrow.',
            'status' => 'in_discussion',
        ]);

        Mail::assertSent(ProjectRequestRepliedMail::class, function ($mail) use ($projectRequest) {
            return $mail->hasTo('bob@client.com') &&
                   $mail->projectRequest->id === $projectRequest->id;
        });
    }

    public function test_admin_can_update_status(): void
    {
        $admin = User::factory()->create();
        $projectRequest = ProjectRequest::create([
            'name' => 'Bob Client',
            'email' => 'bob@client.com',
            'project_type' => 'AI Integration',
            'budget_range' => '$5,000 - $10,000',
            'description' => 'Integrate LLMs with our support desk.',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.project-requests.status', $projectRequest), [
            'status' => 'accepted',
        ]);

        $response->assertRedirect();
        $this->assertEquals('accepted', $projectRequest->fresh()->status);
    }

    public function test_honeypot_rejects_spam_bots_silently(): void
    {
        $response = $this->post(route('project-requests.store'), [
            'name' => 'Spam Bot',
            'email' => 'bot@spam.com',
            'phone' => '+1234567890',
            'project_type' => 'Web Development',
            'budget_range' => '$1,000 - $3,000',
            'description' => 'I am a spam bot seeking to post spam links here.',
            'spam_detector' => 'autofilled_spam_value', // Honeypot triggered
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success'); // Pretends to succeed

        // Assert database does NOT contain this spam record
        $this->assertDatabaseMissing('project_requests', [
            'name' => 'Spam Bot',
            'email' => 'bot@spam.com',
        ]);
    }
}

