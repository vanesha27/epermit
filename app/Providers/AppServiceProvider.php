<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Permit;
use App\Observers\PermitObserver;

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
        Permit::observe(PermitObserver::class);
    }
}
