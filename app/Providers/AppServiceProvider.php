<?php

namespace App\Providers;

use App\Models\OutreachLog;
use App\Observers\OutreachLogObserver;
use Illuminate\Support\ServiceProvider;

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
        OutreachLog::observe(OutreachLogObserver::class);
    }
}
