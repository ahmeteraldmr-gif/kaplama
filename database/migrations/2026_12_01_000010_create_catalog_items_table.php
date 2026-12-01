<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('catalog_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('catalog_category_id')
                ->constrained('catalog_categories')
                ->cascadeOnDelete();
            $table->string('slug', 160)->unique();
            $table->string('title', 200);
            $table->string('subtitle', 220)->nullable();
            $table->string('page_ref', 60)->nullable();
            $table->string('primary_image_path')->nullable();
            $table->text('description')->nullable();
            $table->string('specs_title', 200)->nullable();
            $table->json('specs')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalog_items');
    }
};
