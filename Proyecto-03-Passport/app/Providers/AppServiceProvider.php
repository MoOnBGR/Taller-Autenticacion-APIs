<?php

namespace App\Providers;

use Carbon\CarbonInterval;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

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
       Passport::tokensCan([
        'estudiantes:read'  => 'Consultar información de estudiantes',
        'estudiantes:write' => 'Registrar estudiantes',
        'materias:read'     => 'Consultar materias',
        'matriculas:read'   => 'Consultar matrículas',
    ]);

        Passport::tokensExpireIn(
        CarbonInterval::seconds((int) env('PASSPORT_TOKEN_TTL_SECONDS', 3600))
    );
    }
}
