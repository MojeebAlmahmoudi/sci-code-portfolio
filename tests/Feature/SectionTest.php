<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Features\Sections\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SectionTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Section $section;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();

        // Create a dummy section
        $this->section = Section::create([
            'title' => ['en' => 'About Me', 'ar' => 'من أنا'],
            'slug' => 'about',
            'content' => ['en' => 'English content', 'ar' => 'المحتوى العربي'],
            'sort_order' => 2,
            'status' => 'active',
            'type' => 'about',
        ]);
    }

    public function test_admin_can_update_section_texts_without_image(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.sections.update', $this->section->id), [
            '_method' => 'PUT',
            'title' => [
                'en' => 'Updated About Me',
                'ar' => 'من أنا المحدث',
            ],
            'content' => [
                'en' => 'Updated content',
                'ar' => 'محتوى محدث',
            ],
            'status' => 'active',
            'sort_order' => 3,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('sections', [
            'id' => $this->section->id,
            'sort_order' => 3,
        ]);

        // Check translation was stored correctly
        $updated = $this->section->fresh();
        $this->assertEquals('Updated About Me', $updated->getTranslation('title', 'en'));
        $this->assertEquals('من أنا المحدث', $updated->getTranslation('title', 'ar'));
    }

    public function test_admin_can_upload_webp_png_jpg_images_successfully(): void
    {
        Storage::fake('public');

        foreach (['test-img.webp', 'test-img.png', 'test-img.jpg'] as $filename) {
            $file = UploadedFile::fake()->image($filename);

            $response = $this->actingAs($this->admin)->post(route('admin.sections.update', $this->section->id), [
                '_method' => 'PUT',
                'title' => [
                    'en' => 'Section title',
                    'ar' => 'عنوان القسم',
                ],
                'status' => 'active',
                'sort_order' => 1,
                'image' => $file,
            ]);

            $response->assertRedirect();
            $updatedSection = $this->section->fresh();
            $this->assertNotNull($updatedSection->image);
            Storage::disk('public')->assertExists($updatedSection->image);
        }
    }

    public function test_unsupported_file_type_fails_validation(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->create('document.pdf', 100);

        $response = $this->actingAs($this->admin)->post(route('admin.sections.update', $this->section->id), [
            '_method' => 'PUT',
            'title' => [
                'en' => 'Section title',
                'ar' => 'عنوان القسم',
            ],
            'status' => 'active',
            'sort_order' => 1,
            'image' => $file,
        ]);

        $response->assertSessionHasErrors(['image']);
    }

    public function test_large_file_fails_validation(): void
    {
        Storage::fake('public');
        // Create an image larger than 30MB (30720KB) -> let's say 35MB (35000KB)
        $file = UploadedFile::fake()->image('huge.png')->size(35000);

        $response = $this->actingAs($this->admin)->post(route('admin.sections.update', $this->section->id), [
            '_method' => 'PUT',
            'title' => [
                'en' => 'Section title',
                'ar' => 'عنوان القسم',
            ],
            'status' => 'active',
            'sort_order' => 1,
            'image' => $file,
        ]);

        $response->assertSessionHasErrors(['image']);
    }

    public function test_replacing_image_deletes_old_one_upon_success(): void
    {
        Storage::fake('public');

        // 1. Upload first image
        $file1 = UploadedFile::fake()->image('first.webp');
        $this->actingAs($this->admin)->post(route('admin.sections.update', $this->section->id), [
            '_method' => 'PUT',
            'title' => ['en' => 'Title', 'ar' => 'عنوان'],
            'status' => 'active',
            'sort_order' => 1,
            'image' => $file1,
        ]);

        $path1 = $this->section->fresh()->image;
        Storage::disk('public')->assertExists($path1);

        // 2. Upload second image (replace)
        $file2 = UploadedFile::fake()->image('second.png');
        $response = $this->actingAs($this->admin)->post(route('admin.sections.update', $this->section->id), [
            '_method' => 'PUT',
            'title' => ['en' => 'Title', 'ar' => 'عنوان'],
            'status' => 'active',
            'sort_order' => 1,
            'image' => $file2,
        ]);

        $response->assertRedirect();
        
        $path2 = $this->section->fresh()->image;
        Storage::disk('public')->assertExists($path2);
        
        // Assert old one was deleted
        Storage::disk('public')->assertMissing($path1);
        $this->assertNotEquals($path1, $path2);
    }

    public function test_updating_without_new_image_preserves_old_image(): void
    {
        Storage::fake('public');

        // 1. Upload first image
        $file = UploadedFile::fake()->image('avatar.webp');
        $this->actingAs($this->admin)->post(route('admin.sections.update', $this->section->id), [
            '_method' => 'PUT',
            'title' => ['en' => 'Title', 'ar' => 'عنوان'],
            'status' => 'active',
            'sort_order' => 1,
            'image' => $file,
        ]);

        $path = $this->section->fresh()->image;
        Storage::disk('public')->assertExists($path);

        // 2. Update status and sort order without image input
        $response = $this->actingAs($this->admin)->post(route('admin.sections.update', $this->section->id), [
            '_method' => 'PUT',
            'title' => ['en' => 'Title', 'ar' => 'عنوان'],
            'status' => 'inactive',
            'sort_order' => 5,
        ]);

        $response->assertRedirect();

        // Old image should still exist in storage and DB
        Storage::disk('public')->assertExists($path);
        $this->assertEquals($path, $this->section->fresh()->image);
    }
}
