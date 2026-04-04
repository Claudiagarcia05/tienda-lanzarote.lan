<?php

namespace App\Providers;

use App\Models\Articulo;
use App\Policies\ArticuloPolicy;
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
        Gate::policy(Articulo::class, ArticuloPolicy::class);

        Gate::define('is-admin', function ($user) {
            return $user->isAdmin();
        });
    }
}