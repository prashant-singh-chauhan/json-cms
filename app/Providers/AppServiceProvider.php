<?php

namespace App\Providers;

use App\Models\NavigationMenu;
use App\Support\Settings;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Singleton so the settings map is resolved once per request.
        $this->app->singleton(Settings::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Feed the site menus to the frontend layout in one eager-loaded query,
        // keyed by location so header/footer partials never touch the database.
        View::composer('layouts.frontend', function ($view) {
            $menus = once(fn () => NavigationMenu::where('is_active', true)
                ->with(['rootItems.children'])
                ->get()
                ->keyBy('menu_location'));

            $view->with([
                'headerMenu' => $menus->get('header_primary'),
                'footerServices' => $menus->get('footer_services'),
                'footerCompany' => $menus->get('footer_company'),
            ]);
        });
    }
}
