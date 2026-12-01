<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index()
    {
        return response()->json(Estudiante::all());
    }

    public function show($id)
    {
        $estudiante = Estudiante::find($id);
        if (!$estudiante) {
            return response()->json(['message' => 'No encontrado'], 404);
        }
        return response()->json($estudiante);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'apellidos' => 'required|string',
            'correo' => 'required|email|unique:estudiantes,correo',
            'identificacion' => 'required|string|unique:estudiantes,identificacion',
            'fecha_nacimiento' => 'required|date',
        ]);
        $estudiante = Estudiante::create($data);
        return response()->json($estudiante, 201);
    }
}