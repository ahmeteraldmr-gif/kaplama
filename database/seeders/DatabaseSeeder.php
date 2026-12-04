<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with neutral initial settings and admin user.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@daskapalam.local'],
            [
                'name' => 'DAS KAPALAM Yönetici',
                'password' => Hash::make('DasKapalam2026!'),
                'is_admin' => true,
            ]
        );

        if (SiteSetting::query()->doesntExist()) {
            SiteSetting::query()->create(SiteSetting::defaultAttributes());
        }

        $this->call([
            CatalogSeeder::class,
            SiteContentSeeder::class,
            MediaIntegrationSeeder::class,
            AdminCmsSeeder::class,
        ]);
    }
}
