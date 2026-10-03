<?php

namespace App\Providers;
use Illuminate\Support\ServiceProvider;




class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(\App\Interfaces\HomeFaqInterface::class, \App\Repositories\HomeFaqRepository::class);
        $this->app->bind(\App\Interfaces\HomeAboutInterface::class, \App\Repositories\HomeAboutRepository::class);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
