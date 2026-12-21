<?php

namespace App\Providers;

use App\Models\Disposition;
use App\Policies\DispositionPolicy;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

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
        Carbon::setLocale('id');

        Paginator::useBootstrapFive();

        Gate::policy(Disposition::class, DispositionPolicy::class);
    }
}