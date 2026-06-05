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
                'speed' => '305 km/h', 'transmission' => 'Automatic', 'seats' => 5, 'stock' => 3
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
                'speed' => '318 km/h', 'transmission' => 'Automatic', 'seats' => 2, 'stock' => 6
            ],
            [
                'name' => 'Ferrari F8 Tributo', 'brand' => 'Ferrari', 'type' => 'Supercar', 'price_per_day' => 950,
                'image' => 'https://images.unsplash.com/photo-1592198084033-aade902d1aae?q=80&w=1000&auto=format&fit=crop',
                'description' => 'A celebration of excellence and power.',
                'speed' => '340 km/h', 'transmission' => 'Automatic', 'seats' => 2, 'stock' => 4
            ],
            [
                'name' => 'BMW M5 Competition', 'brand' => 'BMW', 'type' => 'Sports Sedan', 'price_per_day' => 300,
                'image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?q=80&w=1000&auto=format&fit=crop',
                'description' => 'A daily driver that handles like a supercar.',
                'speed' => '305 km/h', 'transmission' => 'Automatic', 'seats' => 5, 'stock' => 5
            ],
            [
                'name' => 'Bugatti Chiron', 'brand' => 'Bugatti', 'type' => 'Hypercar', 'price_per_day' => 5000,
                'image' => 'https://images.unsplash.com/photo-1600712242805-5f78671b24da?q=80&w=1000&auto=format&fit=crop',
                'description' => 'The absolute pinnacle of automotive engineering.',
                'speed' => '420 km/h', 'transmission' => 'Automatic', 'seats' => 2, 'stock' => 2
            ],
            [
                'name' => 'Ford Mustang Shelby GT500', 'brand' => 'Ford', 'type' => 'Muscle', 'price_per_day' => 210,
                'image' => 'https://images.unsplash.com/photo-1584345604476-8ec5e12e42dd?q=80&w=1000&auto=format&fit=crop',
                'description' => 'American muscle at its absolute peak.',
                'speed' => '290 km/h', 'transmission' => 'Automatic', 'seats' => 4, 'stock' => 7
            ],
            // ── NEW SPORTS & LUXURY VEHICLES ──
            [
                'name' => 'McLaren 720S Spider', 'brand' => 'McLaren', 'type' => 'Sports', 'price_per_day' => 850,
                'image' => 'https://images.unsplash.com/photo-1621135802920-133df287f89c?q=80&w=1000&auto=format&fit=crop',
                'description' => 'Open-top supercar thrills with breathtaking acceleration and carbon fibre chassis.',
                'speed' => '341 km/h', 'transmission' => 'Automatic', 'seats' => 2, 'stock' => 5
            ],
            [
                'name' => 'Aston Martin DBS Superleggera', 'brand' => 'Aston Martin', 'type' => 'Sports', 'price_per_day' => 750,
                'image' => 'https://images.unsplash.com/photo-1606016159991-dfe4f2746ad5?q=80&w=1000&auto=format&fit=crop',
                'description' => 'British grand touring excellence with a twin-turbo V12 heart.',
                'speed' => '340 km/h', 'transmission' => 'Automatic', 'seats' => 2, 'stock' => 4
            ],
            [
                'name' => 'Porsche 918 Spyder', 'brand' => 'Porsche', 'type' => 'Sports', 'price_per_day' => 3500,
                'image' => 'https://images.unsplash.com/photo-1614162692292-7ac56d7f7f1e?q=80&w=1000&auto=format&fit=crop',
                'description' => 'Hybrid hypercar that set the Nürburgring ablaze. Pure engineering art.',
                'speed' => '345 km/h', 'transmission' => 'Automatic', 'seats' => 2, 'stock' => 3
            ],
            [
                'name' => 'Lamborghini Huracán EVO', 'brand' => 'Lamborghini', 'type' => 'Sports', 'price_per_day' => 800,
                'image' => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?q=80&w=1000&auto=format&fit=crop',
                'description' => 'Naturally aspirated V10 fury with razor-sharp aerodynamics.',
                'speed' => '325 km/h', 'transmission' => 'Automatic', 'seats' => 2, 'stock' => 6
            ],
            [
                'name' => 'Mercedes-AMG GT Black Series', 'brand' => 'Mercedes', 'type' => 'Sports', 'price_per_day' => 900,
                'image' => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=1000&auto=format&fit=crop',
                'description' => 'The most powerful AMG V8 ever built. Track-focused, road-legal dominance.',
                'speed' => '325 km/h', 'transmission' => 'Automatic', 'seats' => 2, 'stock' => 4
            ],
            [
                'name' => 'Nissan GT-R Nismo', 'brand' => 'Nissan', 'type' => 'Sports', 'price_per_day' => 350,
                'image' => 'https://images.unsplash.com/photo-1565353011156-59bd5e399e12?q=80&w=1000&auto=format&fit=crop',
                'description' => 'The legendary Godzilla — twin-turbo V6 perfection built for speed.',
                'speed' => '315 km/h', 'transmission' => 'Automatic', 'seats' => 4, 'stock' => 7
            ],
            [
                'name' => 'Chevrolet Corvette Z06', 'brand' => 'Chevrolet', 'type' => 'Sports', 'price_per_day' => 400,
                'image' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?q=80&w=1000&auto=format&fit=crop',
                'description' => 'Flat-plane crank V8 that revs to 8600 RPM. American supercar killer.',
                'speed' => '312 km/h', 'transmission' => 'Automatic', 'seats' => 2, 'stock' => 8
            ],
            [
                'name' => 'Audi R8 V10 Performance', 'brand' => 'Audi', 'type' => 'Sports', 'price_per_day' => 600,
                'image' => 'https://images.unsplash.com/photo-1603584173870-7f23fdae1b7a?q=80&w=1000&auto=format&fit=crop',
                'description' => 'Mid-engine masterpiece with Quattro all-wheel drive and a screaming V10.',
                'speed' => '330 km/h', 'transmission' => 'Automatic', 'seats' => 2, 'stock' => 5
            ],
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}
