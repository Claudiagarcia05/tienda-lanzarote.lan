<?php

    namespace App\Providers;

    use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
    use Illuminate\Support\Facades\Gate;
    use App\Models\Articulo;
    use App\Policies\ArticuloPolicy;

    class AuthServiceProvider extends ServiceProvider {
        protected $policies = [
            Articulo::class => ArticuloPolicy::class,
        ];

        public function boot(): void {
            $this->registerPolicies();

            Gate::define('is-admin', function ($user) {
                
                return $user->isAdmin();
            });
        }
    }