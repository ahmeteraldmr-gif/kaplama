<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CatalogController as AdminCatalogController;
use App\Http\Controllers\Admin\CoatingController as AdminCoatingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DesignController as AdminDesignController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\SectorController as AdminSectorController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Public Routes (All Source Pages Mapped Cleanly)
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/hakkimizda', [PageController::class, 'about'])->name('about');
Route::get('/kaplama-teknolojileri', [PageController::class, 'technologies'])->name('technologies.index');

Route::get('/kaplama-cesitleri', [PageController::class, 'coatings'])->name('coatings.index');
Route::get('/kaplama-cesitleri/{slug}', [PageController::class, 'coatingDetail'])->name('coatings.show');

// Direct Source Coating Slugs
Route::get('/p-t-f-e-kaplama-polytetra-fluoro-ethylene', fn () => app(PageController::class)->coatingDetail('p-t-f-e-kaplama-polytetra-fluoro-ethylene'))->name('coatings.ptfe');
Route::get('/f-e-p-kaplama-fluorinated-ethylene-propylene', fn () => app(PageController::class)->coatingDetail('f-e-p-kaplama-fluorinated-ethylene-propylene'))->name('coatings.fep');
Route::get('/p-f-a-perfluoro-alkoxy', fn () => app(PageController::class)->coatingDetail('p-f-a-perfluoro-alkoxy'))->name('coatings.pfa');
Route::get('/xylan', fn () => app(PageController::class)->coatingDetail('xylan'))->name('coatings.xylan');
Route::get('/halar', fn () => app(PageController::class)->coatingDetail('halar'))->name('coatings.halar');
Route::get('/rilsan', fn () => app(PageController::class)->coatingDetail('rilsan'))->name('coatings.rilsan');

Route::get('/sektorler', [PageController::class, 'sectors'])->name('sectors.index');
Route::get('/evsel-ekipmanlar', [PageController::class, 'evsel'])->name('sectors.evsel');
Route::get('/gida-sanayi', [PageController::class, 'gida'])->name('sectors.gida');
Route::get('/mutfak-ekipmanlari', [PageController::class, 'mutfak'])->name('sectors.mutfak');
Route::get('/mutfak-ekipmanlari-2', [PageController::class, 'mutfak'])->name('sectors.mutfak2');

Route::get('/galeri', [PageController::class, 'gallery'])->name('gallery.index');
Route::get('/katalog', [PageController::class, 'catalog'])->name('catalog.index');

Route::get('/iletisim', [ContactController::class, 'index'])->name('contact.index');
Route::post('/iletisim', [ContactController::class, 'store'])->name('contact.store');

// Preserved CMS Dynamic Routes
Route::get('/hizmetler', [PageController::class, 'services'])->name('services.index');
Route::get('/hizmetler/{slug}', [PageController::class, 'serviceDetail'])->name('services.show');
Route::get('/projeler', [PageController::class, 'projects'])->name('projects.index');
Route::get('/projeler/{slug}', [PageController::class, 'projectDetail'])->name('projects.show');

// Admin Authentication & Panel
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.attempt');

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/ayarlar', [AdminSettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/ayarlar', [AdminSettingsController::class, 'update'])->name('settings.update');

        Route::get('/tasarim', [AdminDesignController::class, 'edit'])->name('design.edit');
        Route::put('/tasarim', [AdminDesignController::class, 'update'])->name('design.update');
        Route::post('/tasarim/palet', [AdminDesignController::class, 'applyPreset'])->name('design.preset');

        Route::resource('hizmetler', AdminServiceController::class)
            ->parameters(['hizmetler' => 'service'])
            ->names('services')
            ->except(['show']);

        Route::resource('projeler', AdminProjectController::class)
            ->parameters(['projeler' => 'project'])
            ->names('projects')
            ->except(['show']);

        Route::get('/galeri', [AdminGalleryController::class, 'index'])->name('gallery.index');
        Route::post('/galeri', [AdminGalleryController::class, 'store'])->name('gallery.store');
        Route::patch('/galeri/{galleryImage}', [AdminGalleryController::class, 'update'])->name('gallery.update');
        Route::delete('/galeri/{galleryImage}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');

        Route::resource('kaplamalar', AdminCoatingController::class)
            ->parameters(['kaplamalar' => 'coating'])
            ->names('coatings')
            ->except(['show']);

        Route::resource('sektorler', AdminSectorController::class)
            ->parameters(['sektorler' => 'sector'])
            ->names('sectors')
            ->except(['show']);

        Route::resource('kullanicilar', AdminUserController::class)
            ->parameters(['kullanicilar' => 'user'])
            ->names('users')
            ->except(['show']);

        Route::get('/mesajlar', [AdminMessageController::class, 'index'])->name('messages.index');
        Route::patch('/mesajlar/{message}/okundu', [AdminMessageController::class, 'markRead'])->name('messages.read');
        Route::delete('/mesajlar/{message}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');

        // Katalog Yönetimi
        Route::prefix('katalog')->name('catalog.')->group(function (): void {
            Route::get('/', [AdminCatalogController::class, 'index'])->name('index');
            Route::patch('/siralama', [AdminCatalogController::class, 'updateOrder'])->name('order');

            Route::get('/urunler/yeni', [AdminCatalogController::class, 'create'])->name('items.create');
            Route::post('/urunler', [AdminCatalogController::class, 'store'])->name('items.store');
            Route::get('/urunler/{catalogItem}/duzenle', [AdminCatalogController::class, 'edit'])->name('items.edit');
            Route::put('/urunler/{catalogItem}', [AdminCatalogController::class, 'update'])->name('items.update');
            Route::delete('/urunler/{catalogItem}', [AdminCatalogController::class, 'destroy'])->name('items.destroy');
            Route::patch('/urunler/{catalogItem}/yayin', [AdminCatalogController::class, 'togglePublished'])->name('items.toggle-published');
            Route::patch('/urunler/{catalogItem}/one-cikan', [AdminCatalogController::class, 'toggleFeatured'])->name('items.toggle-featured');

            Route::post('/urunler/{catalogItem}/gorseller', [AdminCatalogController::class, 'storeImages'])->name('items.images.store');
            Route::patch('/urunler/{catalogItem}/gorseller/{image}', [AdminCatalogController::class, 'updateImage'])->name('items.images.update');
            Route::delete('/urunler/{catalogItem}/gorseller/{image}', [AdminCatalogController::class, 'destroyImage'])->name('items.images.destroy');

            Route::get('/kategoriler', [AdminCatalogController::class, 'categories'])->name('categories.index');
            Route::post('/kategoriler', [AdminCatalogController::class, 'storeCategory'])->name('categories.store');
            Route::put('/kategoriler/{category}', [AdminCatalogController::class, 'updateCategory'])->name('categories.update');
            Route::delete('/kategoriler/{category}', [AdminCatalogController::class, 'destroyCategory'])->name('categories.destroy');

            Route::get('/ayarlar', [AdminCatalogController::class, 'editSettings'])->name('settings.edit');
            Route::put('/ayarlar', [AdminCatalogController::class, 'updateSettings'])->name('settings.update');
        });
    });
});
