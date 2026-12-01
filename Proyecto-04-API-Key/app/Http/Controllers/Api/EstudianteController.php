<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Estudiante;

class EstudianteController extends Controller
{
    public function index() { return response()->json(['data' => Estudiante::all()]); }
    public function show(Estudiante $estudiante) { return response()->json(['data' => $estudiante]); }
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:150',
            'correo' => 'required|email|max:150|unique:estudiantes,correo',
            'identificacion' => 'required|string|max:30|unique:estudiantes,identificacion',
            'fecha_nacimiento' => 'required|date|before:today',
        ]);

        return response()->json(['data' => Estudiante::create($datos)], 201);
    }
}
