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
        Schema::create('coating_types', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 160)->unique();
            $table->string('number', 20)->default('01');
            $table->string('list_title', 160);
            $table->string('short_name', 80);
            $table->string('name', 200);
            $table->string('anchor', 80);
            $table->text('home_summary')->nullable();
            $table->json('paragraphs')->nullable();
            $table->json('specs')->nullable();
            $table->text('temperature_resistance')->nullable();
            $table->text('chemical_resistance')->nullable();
            $table->string('card_image_path')->nullable();
            $table->string('banner_image_path')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coating_types');
    }
};
