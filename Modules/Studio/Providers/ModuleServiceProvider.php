<?php

// Phu trach: Duc

namespace Modules\Studio\Providers;

use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../Config/options.php', 'studio');
    }

    public function boot(): void
    {
        // Route web.php da duoc scanner loi nap, khong nap lai o day.
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'studio');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
