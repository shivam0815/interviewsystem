<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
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
    Gate::define('candidate', fn ($user) => in_array($user->role, ['candidate','hr','admin']));
    Gate::define('hr', fn ($user) => in_array($user->role, ['hr','admin']));
    Gate::define('admin', fn ($user) => $user->role === 'admin');
}
}
