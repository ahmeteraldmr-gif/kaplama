<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_assets', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 160);
            $table->string('alt_text', 220)->nullable();
            $table->string('caption', 500)->nullable();
            $table->string('type', 20)->default('image'); // image | video
            $table->string('file_path', 500);
            $table->string('poster_path', 500)->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('usage_hint', 160)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('homepage_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 60)->unique();
            $table->string('label', 120);
            $table->string('eyebrow', 160)->nullable();
            $table->string('title', 220)->nullable();
            $table->text('subtitle')->nullable();
            $table->text('body')->nullable();
            $table->string('cta_primary_text', 100)->nullable();
            $table->string('cta_primary_url', 255)->nullable();
            $table->string('cta_secondary_text', 100)->nullable();
            $table->string('cta_secondary_url', 255)->nullable();
            $table->string('image_path', 500)->nullable();
            $table->string('video_path', 500)->nullable();
            $table->string('poster_path', 500)->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('site_pages', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 140);
            $table->string('hero_title', 200)->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('seo_title', 180)->nullable();
            $table->string('seo_description', 360)->nullable();
            $table->string('hero_image_path', 500)->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('official_documents', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('eyebrow', 140)->nullable();
            $table->string('title', 180);
            $table->string('subtitle', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('pdf_path', 500)->nullable();
            $table->json('pages')->nullable();
            $table->json('facts')->nullable();
            $table->json('results')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('site_settings', function (Blueprint $table): void {
            if (! Schema::hasColumn('site_settings', 'favicon_path')) {
                $table->string('favicon_path', 500)->nullable()->after('logo_path');
            }
            if (! Schema::hasColumn('site_settings', 'footer_text')) {
                $table->string('footer_text', 255)->nullable()->after('address');
            }
            if (! Schema::hasColumn('site_settings', 'animations_enabled')) {
                $table->boolean('animations_enabled')->default(true)->after('card_radius');
            }
        });

        foreach (['coating_types', 'sectors', 'gallery_images'] as $tbl) {
            Schema::table($tbl, function (Blueprint $table) use ($tbl): void {
                if (! Schema::hasColumn($tbl, 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }
    }

    public function down(): void
    {
        foreach (['coating_types', 'sectors', 'gallery_images'] as $tbl) {
            Schema::table($tbl, function (Blueprint $table) use ($tbl): void {
                if (Schema::hasColumn($tbl, 'deleted_at')) {
                    $table->dropSoftDeletes();
                }
            });
        }

        Schema::table('site_settings', function (Blueprint $table): void {
            $cols = array_filter(
                ['favicon_path', 'footer_text', 'animations_enabled'],
                fn (string $c): bool => Schema::hasColumn('site_settings', $c)
            );
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });

        Schema::dropIfExists('official_documents');
        Schema::dropIfExists('site_pages');
        Schema::dropIfExists('homepage_sections');
        Schema::dropIfExists('media_assets');
    }
};
