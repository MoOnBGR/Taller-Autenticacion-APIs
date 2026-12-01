<?php

use App\Http\Controllers\Api\{ApiClientController, EstudianteController, MateriaController, MatriculaController};
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:api-ip')->group(function () {

    // Pública: no requiere API Key
    Route::get('/status', fn () => response()->json(['status' => 'ok']));

    // Protegidas por API Key
    Route::middleware(['api.key', 'throttle:api-key'])->group(function () {
        Route::get('/me', [ApiClientController::class, 'me']);
        Route::get('/materias', [MateriaController::class, 'index']);
        Route::get('/estudiantes', [EstudianteController::class, 'index']);
        Route::get('/estudiantes/{estudiante}', [EstudianteController::class, 'show']);
        Route::post('/estudiantes', [EstudianteController::class, 'store']);
        Route::get('/matriculas', [MatriculaController::class, 'index']);
    });
});
