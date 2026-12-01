<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogItem;
use App\Models\CoatingType;
use App\Models\ContactMessage;
use App\Models\GalleryImage;
use App\Models\Project;
use App\Models\Sector;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard overview.
     */
    public function index(): View
    {
        CatalogSeeder::ensureSeeded();
        SiteContentSeeder::ensureSeeded();

        return view('admin.dashboard', [
            'stats' => [
                'catalog_items' => CatalogItem::query()->count(),
                'coatings' => CoatingType::query()->count(),
                'sectors' => Sector::query()->count(),
                'gallery' => GalleryImage::query()->count(),
                'services' => Service::query()->count(),
                'projects' => Project::query()->count(),
                'unread_messages' => ContactMessage::query()->where('is_read', false)->count(),
                'total_messages' => ContactMessage::query()->count(),
                'users' => User::query()->count(),
            ],
            'recentMessages' => ContactMessage::query()->latest()->take(6)->get(),
            'settings' => SiteSetting::current(),
        ]);
    }
}
