<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Estudiante::all()]);
    }

    public function show(int $id): JsonResponse
    {
        $estudiante = Estudiante::find($id);

        if (! $estudiante) {
            return response()->json(['message' => 'Estudiante no encontrado'], 404);
        }

        return response()->json(['data' => $estudiante]);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'nombre'           => 'required|string|max:100',
            'apellidos'        => 'required|string|max:150',
            'correo'           => 'required|email|unique:estudiantes,correo',
            'identificacion'   => 'required|string|unique:estudiantes,identificacion',
            'fecha_nacimiento' => 'required|date',
        ]);

        $estudiante = Estudiante::create($datos);

        return response()->json(['data' => $estudiante], 201);
    }
}
