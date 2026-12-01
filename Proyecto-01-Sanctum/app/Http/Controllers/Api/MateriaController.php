<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Materia;

class MateriaController extends Controller
{
    public function index()
    {
        return response()->json(Materia::all());
    }
}