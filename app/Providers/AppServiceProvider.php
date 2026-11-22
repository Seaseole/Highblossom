<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\AvailabilityService;
use App\Services\Contracts\AvailabilityServiceInterface;
use App\Services\Settings\SettingsManager;
use App\Support\SystemOverview\ProbeRunner;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

/**
 * Application service provider.
 *
 * Registers core container bindings and production-safe framework defaults.
 * Authorization lives in AuthServiceProvider, queue watchers in
 * QueueMonitoringServiceProvider, and view composers in ViewServiceProvider.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SettingsManager::class, SettingsManager::class);

        $this->app->singleton(AvailabilityServiceInterface::class, AvailabilityService::class);

        // Shared for the request so one section is measured at most once, however
        // many times the page, an export, or a card asks for it.
        $this->app->singleton(ProbeRunner::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schedule::alwaysOnOneServer();

        $this->configureDefaults();

        Model::preventLazyLoading(! app()->isProduction());

        // Fix for MySQL index length limit with utf8mb4
        Schema::defaultStringLength(191);

        Blade::anonymousComponentPath(resource_path('views/layouts'), 'layouts');
        Blade::anonymousComponentPath(resource_path('views/components/admin'), 'admin');
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );
    }
}
