<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Car;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $cars = Car::all();
        
        if ($request->has('all')) {
            return response()->json($cars);
        }
        
        return response()->json([
            'data' => $cars->take(6),
            'total' => $cars->count()
        ]);
    }

    public function show($id)
    {
        $car = Car::findOrFail($id);
        return response()->json($car);
    }
}
