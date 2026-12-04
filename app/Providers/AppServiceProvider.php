<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Services\ThemeService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(ThemeService $themeService): void
    {
        if ($this->app->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
        View::composer('*', function ($view) use ($themeService): void {
            $request = request();

            if (! $request->attributes->has('das_site_settings')) {
                $settings = null;

                try {
                    if (Schema::hasTable('site_settings')) {
                        $settings = SiteSetting::current();
                    }
                } catch (Throwable) {
                    $settings = null;
                }

                if ($settings === null) {
                    $settings = new SiteSetting(SiteSetting::defaultAttributes());
                }

                $request->attributes->set('das_site_settings', $settings);
                $request->attributes->set('das_theme_css', $themeService->buildCssVariables($settings));
                $request->attributes->set('das_theme_fonts_url', $themeService->googleFontsUrl($settings));
            }

            $view->with([
                'siteSettings' => $request->attributes->get('das_site_settings'),
                'themeCssVariables' => $request->attributes->get('das_theme_css'),
                'themeFontsUrl' => $request->attributes->get('das_theme_fonts_url'),
            ]);
        });
    }
}
