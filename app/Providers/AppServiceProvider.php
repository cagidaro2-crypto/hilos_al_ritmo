<?php

namespace App\Providers;

use App\Models\User;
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
        // Un permiso se comprueba con can('clave'). Lo que no está autorizado, se niega.
        Gate::before(fn (User $user, string $permiso): ?bool => $user->tienePermiso($permiso) ? true : null);
    }
}
