<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\SiteInfo;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {

    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Share site info across all views when database/table is available
        try {
            if (Schema::hasTable('site_infos')) {
                $siteInfo = (session()->has('siteInfo')) ? session()->get('siteInfo') : SiteInfo::first();
                $viewShare['siteInfo'] = $siteInfo;
                View::share($viewShare);
            }
        } catch (\Throwable $e) {
            // Skip view sharing if database is not yet configured or reachable
        }
    }
}
