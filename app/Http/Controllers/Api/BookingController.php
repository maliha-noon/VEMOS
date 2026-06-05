<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Booking;
use App\Models\Car;

class BookingController extends Controller
{
    public function index()
    {
        return response()->json(Booking::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'user_name' => 'required|string',
            'user_email' => 'required|email',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'total_price' => 'required|numeric',
        ]);

        $car = Car::find($request->car_id);
        
        if ($car->stock <= 0) {
            return response()->json([
                'message' => 'Sorry, this vehicle is currently out of stock.'
            ], 400);
        }

        $booking = Booking::create($request->all());

        // Decrement stock
        $car->decrement('stock');

        return response()->json([
            'message' => 'Booking created successfully!',
            'booking' => $booking
        ], 201);
    }
    public function cancel($id)
    {
        $booking = Booking::findOrFail($id);
        
        if ($booking->status === 'cancelled') {
            return response()->json(['message' => 'Booking is already cancelled.'], 400);
        }

        $booking->update(['status' => 'cancelled']);

        // Increment stock back
        $car = Car::find($booking->car_id);
        if ($car) {
            $car->increment('stock');
        }

        return response()->json([
            'message' => 'Booking cancelled successfully!',
            'booking' => $booking
        ]);
    }
}
