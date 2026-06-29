<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
            $table->json('benefits')->nullable();
            $table->json('technologies')->nullable();
            $table->json('process')->nullable();
            $table->json('faq')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['slug', 'benefits', 'technologies', 'process', 'faq']);
        });
    }
};
