<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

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
        // Evita que Cloudflare Rocket Loader retrase el script de Livewire
        // (si lo retrasa, Livewire no arranca y la pantalla deja de ser reactiva).
        Livewire::useScriptTagAttributes(['data-cfasync' => 'false']);

        // Administradores: correos listados en APP_ADMINS (separados por coma).
        // Se usa para proteger catálogos globales como "estados".
        Gate::define('admin', fn (User $user) => in_array(
            strtolower($user->email),
            config('app.admins', []),
            true
        ));
    }
}
