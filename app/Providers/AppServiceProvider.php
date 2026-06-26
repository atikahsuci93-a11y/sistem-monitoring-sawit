<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\Gate::define('manage-panen', function (\App\Models\User $user) {
            return in_array($user->role, ['Admin', 'Pimpinan', 'Karyawan']);
        });

        \Illuminate\Support\Facades\Gate::define('manage-lokasi', function (\App\Models\User $user) {
            return in_array($user->role, ['Admin', 'Pimpinan']);
        });
    }
}
