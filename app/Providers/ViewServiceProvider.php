<?php

declare(strict_types=1);

namespace App\Providers;

use App\Http\View\Composers\GlobalSettingsComposer;
use App\Http\View\Composers\SiteFooterComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

/**
 * View service provider.
 *
 * Registers the view composers. The global settings composer is bound as a
 * singleton so its payload is built once per request, however many views
 * render during it.
 */
final class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register view composer bindings.
     */
    public function register(): void
    {
        $this->app->singleton(GlobalSettingsComposer::class);
    }

    /**
     * Attach the composers to their views.
     */
    public function boot(): void
    {
        View::composer('*', GlobalSettingsComposer::class);
        View::composer('partials.site-footer', SiteFooterComposer::class);
    }
}
