<?php

use Illuminate\Support\Facades\Route;

Route::get('/public', function () {
    return response()->json(['message' => 'Esta ruta es pública']);
});

Route::middleware('basic.auth')->group(function () {
    Route::get('/me', function () {
        return response()->json([
            'message' => 'Usuario autenticado correctamente',
            'user' => request()->user()
        ]);
    });

    Route::get('/estudiantes', function () {
        return response()->json(['estudiantes' => []]);
    });

    Route::get('/materias', function () {
        return response()->json(['materias' => []]);
    });
});
