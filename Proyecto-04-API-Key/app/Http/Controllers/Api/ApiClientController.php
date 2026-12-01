<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApiClientController extends Controller
{
    public function me(Request $request) { return response()->json(['data' => $request->attributes->get('api_client')]); }
}
