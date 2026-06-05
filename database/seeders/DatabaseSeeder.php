<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CarSeeder::class);
        $this->call(BookingSeeder::class);

        User::updateOrCreate(
            ['email' => 'parvinmaliha26@gmail.com'],
            [
                'name' => 'Parvin Maliha',
                'password' => bcrypt('admin123'),
                'plain_password' => 'admin123',
                'role' => 'admin',
            ]
        );
    }
}
