<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Car;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Car::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $cars = [
            [
                'name' => 'Lamborghini Urus', 'brand' => 'Lamborghini', 'type' => 'Sport SUV', 'price_per_day' => 500,
                'image' => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?q=80&w=1000&auto=format&fit=crop',
                'description' => 'Performance and utility in one aggressive package.',
                'speed' => '305 km/h', 'transmission' => 'Automatic', 'seats' => 5, 'stock' => 1
            ],
            [
                'name' => 'Tesla Model S Plaid', 'brand' => 'Tesla', 'type' => 'Electric', 'price_per_day' => 200,
                'image' => 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?q=80&w=1000&auto=format&fit=crop',
                'description' => 'The quickest accelerating car in production today.',
                'speed' => '322 km/h', 'transmission' => 'Single Speed', 'seats' => 5, 'stock' => 8
            ],
            [
                'name' => 'Porsche 911 GT3', 'brand' => 'Porsche', 'type' => 'Sports', 'price_per_day' => 450,
                'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1000&auto=format&fit=crop',
                'description' => 'A true track weapon that you can drive on the street.',
                'speed' => '318 km/h', 'transmission' => 'Automatic', 'seats' => 2, 'stock' => 4
            ],
            [
                'name' => 'Ferrari F8 Tributo', 'brand' => 'Ferrari', 'type' => 'Supercar', 'price_per_day' => 950,
                'image' => 'https://images.unsplash.com/photo-1592198084033-aade902d1aae?q=80&w=1000&auto=format&fit=crop',
                'description' => 'A celebration of excellence and power.',
                'speed' => '340 km/h', 'transmission' => 'Automatic', 'seats' => 2, 'stock' => 1
            ],
            [
                'name' => 'BMW M5 Competition', 'brand' => 'BMW', 'type' => 'Sports Sedan', 'price_per_day' => 300,
                'image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?q=80&w=1000&auto=format&fit=crop',
                'description' => 'A daily driver that handles like a supercar.',
                'speed' => '305 km/h', 'transmission' => 'Automatic', 'seats' => 5, 'stock' => 4
            ],
            [
                'name' => 'Bugatti Chiron', 'brand' => 'Bugatti', 'type' => 'Hypercar', 'price_per_day' => 5000,
                'image' => 'https://images.unsplash.com/photo-1600712242805-5f78671b24da?q=80&w=1000&auto=format&fit=crop',
                'description' => 'The absolute pinnacle of automotive engineering.',
                'speed' => '420 km/h', 'transmission' => 'Automatic', 'seats' => 2, 'stock' => 1
            ],
            [
                'name' => 'Ford Mustang Shelby GT500', 'brand' => 'Ford', 'type' => 'Muscle', 'price_per_day' => 210,
                'image' => 'https://images.unsplash.com/photo-1584345604476-8ec5e12e42dd?q=80&w=1000&auto=format&fit=crop',
                'description' => 'American muscle at its absolute peak.',
                'speed' => '290 km/h', 'transmission' => 'Automatic', 'seats' => 4, 'stock' => 7
            ]
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}
