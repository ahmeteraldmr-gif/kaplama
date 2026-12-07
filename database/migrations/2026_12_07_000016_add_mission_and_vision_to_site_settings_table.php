<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            if (! Schema::hasColumn('site_settings', 'mission_title')) {
                $table->string('mission_title', 160)->default('Misyonumuz')->after('about_approach_content');
            }
            if (! Schema::hasColumn('site_settings', 'mission_content')) {
                $table->text('mission_content')->nullable()->after('mission_title');
            }
            if (! Schema::hasColumn('site_settings', 'mission_image_path')) {
                $table->string('mission_image_path', 500)->nullable()->after('mission_content');
            }
            if (! Schema::hasColumn('site_settings', 'mission_visible')) {
                $table->boolean('mission_visible')->default(true)->after('mission_image_path');
            }
            if (! Schema::hasColumn('site_settings', 'vision_title')) {
                $table->string('vision_title', 160)->default('Vizyonumuz')->after('mission_visible');
            }
            if (! Schema::hasColumn('site_settings', 'vision_content')) {
                $table->text('vision_content')->nullable()->after('vision_title');
            }
            if (! Schema::hasColumn('site_settings', 'vision_image_path')) {
                $table->string('vision_image_path', 500)->nullable()->after('vision_content');
            }
            if (! Schema::hasColumn('site_settings', 'vision_visible')) {
                $table->boolean('vision_visible')->default(true)->after('vision_image_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $columns = array_values(array_filter([
                'mission_title',
                'mission_content',
                'mission_image_path',
                'mission_visible',
                'vision_title',
                'vision_content',
                'vision_image_path',
                'vision_visible',
            ], fn (string $col): bool => Schema::hasColumn('site_settings', $col)));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
