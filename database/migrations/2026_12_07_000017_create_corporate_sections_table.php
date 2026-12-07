<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('corporate_sections')) {
            Schema::create('corporate_sections', function (Blueprint $table): void {
                $table->id();
                $table->string('key', 60)->unique();
                $table->string('label', 120);
                $table->string('eyebrow', 140)->nullable();
                $table->string('title', 200);
                $table->string('subtitle', 255)->nullable();
                $table->text('content')->nullable();
                $table->json('items')->nullable();
                $table->string('image_path', 500)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_visible')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('corporate_sections');
    }
};
