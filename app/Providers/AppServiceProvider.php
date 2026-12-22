<?php

namespace App\Providers;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
         View::composer(['layout.admin', 'layout.app'], function ($view) {
        $view->with('siteSettings', SiteSetting::firstOrCreate([]));

});
    }
}

