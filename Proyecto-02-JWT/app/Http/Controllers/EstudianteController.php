<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\JsonResponse;

class EstudianteController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Estudiante::all());
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(Estudiante::findOrFail($id));
    }
}