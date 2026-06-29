<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->string('category')->default('frontend'); // frontend, backend, tools, soft
            $table->integer('proficiency')->default(0); // 0-100 percentage
            $table->string('icon')->nullable(); // svg or class name
            $table->string('color')->nullable(); // Hex color for the skill badge
            $table->integer('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};
