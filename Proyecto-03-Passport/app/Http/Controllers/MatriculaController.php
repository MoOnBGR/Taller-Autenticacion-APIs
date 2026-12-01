<?php

namespace App\Http\Controllers;

use App\Models\Matricula;
use Illuminate\Http\JsonResponse;

class MatriculaController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Matricula::all()]);
    }
}
