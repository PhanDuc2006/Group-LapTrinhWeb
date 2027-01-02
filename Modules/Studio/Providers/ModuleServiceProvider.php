<?php

namespace Modules\Studio\Providers;

use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Đăng ký thư mục giao diện
        $this->loadViewsFrom(
            __DIR__ . '/../Resources/views',
            'studio'
        );

        // Đăng ký thư mục migration
        $this->loadMigrationsFrom(
            __DIR__ . '/../Database/Migrations'
        );
    }
}