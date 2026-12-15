<?php

namespace App\Providers;

use App\Models\Review;
use App\Observers\ReviewObserver;
use App\View\Composers\AdminSidebarComposer;
use Illuminate\Support\Facades\View;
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
        Review::observe(ReviewObserver::class);
        View::composer('layouts.admin', AdminSidebarComposer::class);
    }
}
