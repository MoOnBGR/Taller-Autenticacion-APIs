<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Matricula;

class MatriculaController extends Controller
{
    public function index()
    {
        return response()->json(
            Matricula::with(['estudiante','materia'])->get()
        );
    }
}