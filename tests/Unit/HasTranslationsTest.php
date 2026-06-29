<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Core\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TestTranslatableModel extends Model
{
    use HasTranslations;

    protected $table = 'test_translatable_models';

    protected $fillable = ['title', 'description', 'content'];

    protected array $translatable = ['title', 'description', 'content'];
}

class HasTranslationsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Create temporary table in SQLite memory database
        Schema::create('test_translatable_models', function (Blueprint $table) {
            $table->id();
            $table->json('title')->nullable();
            $table->json('description')->nullable();
            $table->json('content')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('test_translatable_models');
        parent::tearDown();
    }

    public function test_translation_retrieval_and_automatic_locale_resolution(): void
    {
        $model = new TestTranslatableModel();
        $model->setTranslation('title', 'en', 'Hello English');
        $model->setTranslation('title', 'ar', 'مرحبا عربي');
        $model->save();

        // Set locale to English
        app()->setLocale('en');
        $this->assertEquals('Hello English', $model->title);

        // Set locale to Arabic
        app()->setLocale('ar');
        $this->assertEquals('مرحبا عربي', $model->title);
    }

    public function test_fallback_locale(): void
    {
        config(['app.fallback_locale' => 'en']);
        app()->setLocale('fr'); // Active locale has no translation

        $model = new TestTranslatableModel();
        $model->setTranslation('title', 'en', 'Fallback English');
        $model->save();

        $this->assertEquals('Fallback English', $model->title);
    }

    public function test_missing_translation_returns_first_available_or_null(): void
    {
        app()->setLocale('fr');
        config(['app.fallback_locale' => 'de']);

        $model = new TestTranslatableModel();
        $model->setTranslation('title', 'es', 'Spanish Title');
        $model->save();

        // fr & de are missing, should return first available locale translation (es)
        $this->assertEquals('Spanish Title', $model->title);

        // Empty translations should return null
        $model2 = new TestTranslatableModel();
        $this->assertNull($model2->title);
    }

    public function test_setting_translations_directly_via_array(): void
    {
        $model = TestTranslatableModel::create([
            'title' => [
                'en' => 'English title',
                'ar' => 'العنوان العربي',
            ]
        ]);

        app()->setLocale('en');
        $this->assertEquals('English title', $model->title);

        app()->setLocale('ar');
        $this->assertEquals('العنوان العربي', $model->title);
    }

    public function test_serialization_toArray_and_toJson(): void
    {
        $model = TestTranslatableModel::create([
            'title' => [
                'en' => 'Title EN',
                'ar' => 'العنوان AR',
            ]
        ]);

        $array = $model->toArray();
        $this->assertIsArray($array['title']);
        $this->assertEquals('Title EN', $array['title']['en']);
        $this->assertEquals('العنوان AR', $array['title']['ar']);

        $json = $model->toJson();
        $this->assertStringContainsString('"Title EN"', $json);
        $this->assertStringContainsString('"\u0627\u0644\u0639\u0646\u0648\u0627\u0646 AR"', $json);
    }

    public function test_update_translations(): void
    {
        $model = TestTranslatableModel::create([
            'title' => [
                'en' => 'Old Title EN',
                'ar' => 'العنوان القديم',
            ]
        ]);

        $model->update([
            'title' => [
                'en' => 'New Title EN',
                'ar' => 'العنوان الجديد',
            ]
        ]);

        app()->setLocale('en');
        $this->assertEquals('New Title EN', $model->title);

        app()->setLocale('ar');
        $this->assertEquals('العنوان الجديد', $model->title);
    }

    public function test_single_string_assignment_sets_current_locale(): void
    {
        app()->setLocale('en');
        $model = new TestTranslatableModel();
        $model->title = 'Only English';
        $model->save();

        $this->assertEquals(['en' => 'Only English'], $model->getTranslations('title'));
    }

    public function test_has_translation_helper(): void
    {
        $model = new TestTranslatableModel();
        $model->setTranslation('title', 'en', 'English Title');

        $this->assertTrue($model->hasTranslation('title', 'en'));
        $this->assertFalse($model->hasTranslation('title', 'ar'));
    }
}
