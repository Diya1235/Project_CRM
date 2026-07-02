<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Lead;
use App\Events\LeadStatusChanged;
use App\Listeners\CreateStatusActivity;
use Illuminate\Support\Facades\Event;
use App\Policies\LeadPolicy;
use Illuminate\Support\Facades\Gate;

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
        //
        Event::listen(
        LeadStatusChanged::class,
        CreateStatusActivity::class
    );

        Gate::policy(
    Lead::class,
    LeadPolicy::class
);
    }
}
