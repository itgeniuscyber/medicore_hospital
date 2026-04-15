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
        // 1. Gate for viewing data (Admins and Doctors)
        Gate::define('view-data', function (User $user) {
            return in_array($user->role, ['admin', 'doctor']);
        });

        // 2. Gate for managing data (Creating, Updating, Deleting - Admins only)
        Gate::define('manage-data', function (User $user) {
            return $user->role === 'admin';
        });

        // 3. Gate for managing users (Admins only)
        Gate::define('manage-users', function (User $user) {
            return $user->role === 'admin';
        });
    }
}
