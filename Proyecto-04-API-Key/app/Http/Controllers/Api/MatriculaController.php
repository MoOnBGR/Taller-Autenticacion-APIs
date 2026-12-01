<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Matricula;

class MatriculaController extends Controller
{
    public function index() { return response()->json(['data' => Matricula::with(['estudiante', 'materia'])->get()]); }
}
