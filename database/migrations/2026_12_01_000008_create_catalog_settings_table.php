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
        Schema::create('catalog_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('hero_eyebrow', 180)->default('DAS ENDÜSTRİYEL KAPLAMA — KATALOG 2024');
            $table->string('hero_title', 200)->default('DİJİTAL ÜRÜN & UYGULAMA KATALOĞU');
            $table->text('hero_description')->nullable();
            $table->string('hero_image_path')->nullable();
            $table->string('pdf_path')->nullable();
            $table->string('pdf_filename', 180)->default('DAS-Katalog-2024-1.pdf');
            $table->string('pdf_button_text', 120)->default('Orijinal Katalog PDF İndir');
            $table->boolean('show_pdf_download')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalog_settings');
    }
};
