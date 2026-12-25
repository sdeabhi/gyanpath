<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('access-admin', fn (User $user): bool => $user->is_active && $user->isAdmin());

        Blade::component('layouts.app', 'app-layout');
        Blade::component('layouts.guest', 'guest-layout');
        Blade::component('layouts.admin', 'admin-layout');
    }
}
