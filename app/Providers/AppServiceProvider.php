<?php

namespace App\Providers;

//use Doctrine\DBAL\Schema\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;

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
        // URL::forceScheme('https');

        if (Schema::hasTable('stuff_designations')) {
            // ১. সব ডেজিগনেশন শেয়ার 
            view()->share('allDesignations', \App\Models\StuffDesignation::all());
        }

        if (Schema::hasTable('site_Settings')) {
            // ২. সাইট সেটিংস শেয়ার  (এটি একটি আলাদা লাইনে )
            view()->share('siteSettings', \App\Models\SiteSetting::first());
        }



        // ৩. প্যাজিনেটর সেটআপ

        Paginator::useBootstrapFive();
    }
}
