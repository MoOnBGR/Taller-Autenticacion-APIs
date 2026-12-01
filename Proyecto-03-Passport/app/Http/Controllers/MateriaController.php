<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use Illuminate\Http\JsonResponse;

class MateriaController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Materia::all()]);
    }
}
