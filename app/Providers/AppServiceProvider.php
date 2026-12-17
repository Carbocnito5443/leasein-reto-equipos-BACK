<?php

namespace App\Providers;

use App\Domain\Equipos\RepositorioEquipos;
use App\Infrastructure\Equipos\RepositorioPostgres;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RepositorioEquipos::class, RepositorioPostgres::class);
    }
}
