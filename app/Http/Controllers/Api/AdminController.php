<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function getStats()
    {
        $totalRevenue = Booking::sum('total_price');
        $totalBookings = Booking::count();
        $totalCustomers = User::where('role', 'user')->count();
        $pendingBookings = Booking::where('status', 'pending')->count();

        // Get revenue trends (last 7 days - mock data structure if no dates, but we have timestamps)
        $trends = Booking::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_price) as total')
        )
        ->groupBy('date')
        ->orderBy('date', 'ASC')
        ->get();

        return response()->json([
            'revenue' => $totalRevenue,
            'bookings' => $totalBookings,
            'customers' => $totalCustomers,
            'pending' => $pendingBookings,
            'trends' => $trends
        ]);
    }

    public function getAllBookings()
    {
        $bookings = DB::table('bookings')
            ->join('cars', 'bookings.car_id', '=', 'cars.id')
            ->leftJoin('users', 'bookings.user_email', '=', 'users.email')
            ->select('bookings.*', 'cars.name as car_name', 'users.plain_password')
            ->orderBy('bookings.created_at', 'DESC')
            ->get();
            
        return response()->json($bookings);
    }

    public function getAllCustomers()
    {
        // Get unique customers from bookings (even if not registered) 
        // + merged with registered users
        $bookingEmails = Booking::select('user_email', 'user_name')
            ->groupBy('user_email', 'user_name')
            ->get();

        return response()->json($bookingEmails);
    }
}
