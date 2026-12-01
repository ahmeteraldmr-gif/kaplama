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
        Schema::create('site_settings', function (Blueprint $table): void {
            $table->id();

            // Marka & Medya
            $table->string('brand_name')->default('DAS KAPALAM');
            $table->string('site_title')->default('DAS KAPALAM');
            $table->string('site_tagline')->nullable();
            $table->text('site_description')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('hero_image_path')->nullable();

            // Ana Sayfa Metinleri
            $table->string('hero_eyebrow')->nullable();
            $table->string('hero_title')->default('DAS KAPALAM');
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_cta_text')->default('İletişime Geçin');

            $table->string('about_title')->default('Hakkımızda');
            $table->string('about_subtitle')->nullable();
            $table->text('about_content')->nullable();
            $table->string('about_approach_title')->nullable();
            $table->text('about_approach_content')->nullable();

            $table->string('services_section_title')->default('Hizmetlerimiz');
            $table->text('services_section_subtitle')->nullable();
            $table->string('projects_section_title')->default('Projelerimiz ve Referanslarımız');
            $table->text('projects_section_subtitle')->nullable();
            $table->string('why_us_section_title')->default('Neden Biz?');
            $table->text('why_us_section_subtitle')->nullable();
            $table->json('why_us_items')->nullable();

            // İletişim & Sosyal Medya (Yönetim panelinden doldurulur)
            $table->string('phone', 60)->nullable();
            $table->string('whatsapp', 60)->nullable();
            $table->string('email', 160)->nullable();
            $table->text('address')->nullable();
            $table->string('working_hours', 160)->nullable();
            $table->text('map_embed_url')->nullable();
            $table->string('social_instagram')->nullable();
            $table->string('social_linkedin')->nullable();
            $table->string('social_facebook')->nullable();
            $table->string('social_youtube')->nullable();

            // SEO Ayarları
            $table->string('seo_home_title')->nullable();
            $table->text('seo_home_description')->nullable();
            $table->string('seo_services_title')->nullable();
            $table->text('seo_services_description')->nullable();
            $table->string('seo_projects_title')->nullable();
            $table->text('seo_projects_description')->nullable();
            $table->string('seo_contact_title')->nullable();
            $table->text('seo_contact_description')->nullable();

            // Dinamik Tasarım Sistemi (TASARIM AYARLARI)
            $table->string('theme_preset', 40)->default('midnight-gold');
            $table->string('theme_mode', 16)->default('light');
            $table->string('color_primary', 20)->default('#101820');
            $table->string('color_secondary', 20)->default('#1C2935');
            $table->string('color_accent', 20)->default('#D4A853');
            $table->string('color_background', 20)->default('#F4F2ED');
            $table->string('color_surface', 20)->default('#FFFFFF');
            $table->string('color_text', 20)->default('#202833');
            $table->string('color_text_muted', 20)->default('#8A929B');
            $table->string('color_button', 20)->default('#D4A853');
            $table->string('font_heading', 80)->default('Plus Jakarta Sans');
            $table->string('font_body', 80)->default('Inter');
            $table->unsignedSmallInteger('button_radius')->default(8);
            $table->unsignedSmallInteger('card_radius')->default(14);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
