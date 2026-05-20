<?php

namespace App\Providers;

use App\Models\Menu;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $menus = Schema::hasTable('menu') ? Menu::all() : collect();
            $siteSettings = Schema::hasTable('site_settings') ? SiteSetting::query()->first() : null;

            $view->with('menus', $menus);
            $view->with('siteSettings', $siteSettings);
        });

        \Illuminate\Support\Facades\Blade::directive('embedUrl', function ($expression) {
            return "<?php echo \App\Helpers\VideoEmbed::toEmbedUrl({$expression}); ?>";
        });
    }
}
