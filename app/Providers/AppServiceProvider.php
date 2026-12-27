<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        Gate::define('access-admin', fn (User $user): bool => $user->status === 'active' && $user->hasRole('admin'));
        Gate::define('access-cashier', fn (User $user): bool => $user->status === 'active' && ($user->hasRole('admin') || $user->hasRole('cashier')));
        Gate::define('access-barista', fn (User $user): bool => $user->status === 'active' && ($user->hasRole('admin') || $user->hasRole('barista')));
    }
}
