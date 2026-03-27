<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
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
        // Define a gate for each permission slug.
        // Admins bypass all gates automatically.
        Gate::before(function ($user) {
            if ($user->isAdmin()) {
                return true;
            }
        });

        $permissions = [
            'dashboard', 'projects', 'labour-categories', 'labours',
            'attendance', 'wages', 'advances', 'salaries',
            'expenses', 'bills', 'reports', 'users', 'theme-settings',
        ];

        foreach ($permissions as $slug) {
            Gate::define($slug, function ($user) use ($slug) {
                return $user->hasPermission($slug);
            });
        }
    }
}
