<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Models\SocialLink;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        try {
            View::share('siteSettings', SiteSetting::get());
            View::share('socialLinks', SocialLink::active()->ordered()->get());
        } catch (\Exception $e) {
            // Table may not exist yet during migrations
        }

        View::share('availableLocales', config('app.available_locales', ['en', 'th']));
        View::share('currentLocale', app()->getLocale());

        \Blade::directive('localizedRoute', function ($expression) {
            return "<?php echo \\App\\Helpers\\LocaleHelper::localizedRoute({$expression}); ?>";
        });
    }
}
