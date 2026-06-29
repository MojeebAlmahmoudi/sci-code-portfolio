<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Features\Resources\Models\Resource;
use App\Features\Newsletter\Models\Subscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_resource(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $file = UploadedFile::fake()->create('guide.pdf', 1000);

        $response = $this->actingAs($admin)->post(route('admin.resources.store'), [
            'title' => [
                'en' => 'Laravel Guide',
                'ar' => 'دليل لارافل',
            ],
            'slug' => 'laravel-guide',
            'description' => [
                'en' => 'A complete guide to Laravel.',
                'ar' => 'دليل كامل للارافل.',
            ],
            'file' => $file,
            'is_gated' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('resources', [
            'slug' => 'laravel-guide',
            'is_gated' => true,
        ]);

        $resource = Resource::where('slug', 'laravel-guide')->first();
        Storage::disk('public')->assertExists($resource->file_path);
    }

    public function test_public_user_can_download_free_resource_directly(): void
    {
        Storage::fake('public');
        
        $filePath = 'resources/free-guide.pdf';
        Storage::disk('public')->put($filePath, 'fake content');

        $resource = Resource::create([
            'title' => ['en' => 'Free Cheat Sheet'],
            'slug' => 'free-cheat-sheet',
            'file_path' => $filePath,
            'is_gated' => false,
            'is_active' => true,
        ]);

        $response = $this->post(route('resources.download', $resource));
        $response->assertStatus(200); // File download response stream
        $this->assertEquals(1, $resource->fresh()->download_count);
    }

    public function test_public_user_cannot_download_gated_resource_without_email(): void
    {
        Storage::fake('public');
        
        $filePath = 'resources/gated-guide.pdf';
        Storage::disk('public')->put($filePath, 'fake content');

        $resource = Resource::create([
            'title' => ['en' => 'Gated Cheat Sheet'],
            'slug' => 'gated-cheat-sheet',
            'file_path' => $filePath,
            'is_gated' => true,
            'is_active' => true,
        ]);

        $response = $this->post(route('resources.download', $resource));
        $response->assertSessionHasErrors(['email']);
        $this->assertEquals(0, $resource->fresh()->download_count);
    }

    public function test_public_user_can_download_gated_resource_with_email_subscribes(): void
    {
        Storage::fake('public');
        
        $filePath = 'resources/gated-guide.pdf';
        Storage::disk('public')->put($filePath, 'fake content');

        $resource = Resource::create([
            'title' => ['en' => 'Gated Cheat Sheet'],
            'slug' => 'gated-cheat-sheet',
            'file_path' => $filePath,
            'is_gated' => true,
            'is_active' => true,
        ]);

        $response = $this->post(route('resources.download', $resource), [
            'name' => 'Alice Doe',
            'email' => 'alice@test.com',
        ]);

        $response->assertStatus(200); // File download response
        $this->assertEquals(1, $resource->fresh()->download_count);

        // Assert subscriber registered in newsletter table
        $this->assertDatabaseHas('subscribers', [
            'email' => 'alice@test.com',
            'name' => 'Alice Doe',
            'status' => 'active',
        ]);
    }
}
