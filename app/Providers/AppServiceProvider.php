<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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
        Blade::component('admin.sidebar', \App\View\Components\Admin\Sidebar::class);
        Blade::component('admin.topbar', \App\View\Components\Admin\Topbar::class);
    }

}
