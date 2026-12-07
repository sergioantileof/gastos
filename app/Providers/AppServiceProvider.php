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
        // Administradores: correos listados en APP_ADMINS (separados por coma).
        // Se usa para proteger catálogos globales como "estados".
        Gate::define('admin', fn (User $user) => in_array(
            strtolower($user->email),
            config('app.admins', []),
            true
        ));
    }
}
