<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\User;
use App\Models\Car;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure we have a dummy user
        $user = User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Demo User',
                'password' => bcrypt('user123'),
                'plain_password' => 'user123',
                'role' => 'user',
            ]
        );

        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            User::create([
                'name' => 'Admin Owner',
                'email' => 'admin@vemos.com',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ]);
        }

        $cars = Car::all();
        if ($cars->isEmpty()) return;

        // Create some permanent dummy bookings
        Booking::truncate();

        Booking::create([
            'car_id' => $cars[0]->id,
            'user_name' => 'Demo User',
            'user_email' => 'user@example.com',
            'start_date' => Carbon::now()->subDays(5),
            'end_date' => Carbon::now()->subDays(3),
            'total_price' => $cars[0]->price_per_day * 2,
            'status' => 'confirmed',
        ]);

        Booking::create([
            'car_id' => $cars[1]->id,
            'user_name' => 'Demo User',
            'user_email' => 'user@example.com',
            'start_date' => Carbon::now()->addDays(2),
            'end_date' => Carbon::now()->addDays(5),
            'total_price' => $cars[1]->price_per_day * 3,
            'status' => 'pending',
        ]);

        Booking::create([
            'car_id' => $cars[2]->id,
            'user_name' => 'Demo User',
            'user_email' => 'user@example.com',
            'start_date' => Carbon::now()->addDays(10),
            'end_date' => Carbon::now()->addDays(12),
            'total_price' => $cars[2]->price_per_day * 2,
            'status' => 'pending',
        ]);
    }
}
