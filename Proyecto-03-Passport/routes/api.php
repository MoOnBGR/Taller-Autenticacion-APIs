<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\MatriculaController;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner as ClientScope;

// Identidad y revocación: cualquier token válido de cliente
Route::middleware(ClientScope::class)->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Recursos académicos: cada uno exige su scope
Route::get('/estudiantes', [EstudianteController::class, 'index'])
    ->middleware(ClientScope::using('estudiantes:read'));

Route::get('/estudiantes/{id}', [EstudianteController::class, 'show'])
    ->middleware(ClientScope::using('estudiantes:read'));

Route::post('/estudiantes', [EstudianteController::class, 'store'])
    ->middleware(ClientScope::using('estudiantes:write'));

Route::get('/materias', [MateriaController::class, 'index'])
    ->middleware(ClientScope::using('materias:read'));

Route::get('/matriculas', [MatriculaController::class, 'index'])
    ->middleware(ClientScope::using('matriculas:read'));
