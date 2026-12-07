<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use App\Models\MailSetting;
use App\Models\PowerbiUrl;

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
        Paginator::useBootstrapFour();
        MailSetting::applyConfig();
        View::composer('*', function ($view) {
            $view->with('powerbi', PowerbiUrl::latest()->first());
        });
    }
}
