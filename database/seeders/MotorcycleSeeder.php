<?php

namespace Database\Seeders;

use App\Models\Motorcycle;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MotorcycleSeeder extends Seeder
{
    public function run(): void
    {
        $motorcycles = [
            [
                'category' => 'Matic',
                'brand' => 'Honda',
                'name' => 'Honda Vario 160',
                'plate_number' => 'DEMO-001',
                'price_per_day' => 90000,
                'tank_capacity' => 5.5,
                'description' => 'Motor matic yang nyaman untuk perjalanan sehari-hari.',
                'image' => 'motorcycles/vario-160.jpg',
            ],
            [
                'category' => 'Matic',
                'brand' => 'Honda',
                'name' => 'Honda Scoopy',
                'plate_number' => 'DEMO-002',
                'price_per_day' => 75000,
                'tank_capacity' => 4.2,
                'description' => 'Motor matic dengan desain klasik dan praktis.',
                'image' => 'motorcycles/scoopy.jpg',
            ],
            [
                'category' => 'Matic',
                'brand' => 'Yamaha',
                'name' => 'Yamaha Aerox 155',
                'plate_number' => 'DEMO-003',
                'price_per_day' => 100000,
                'tank_capacity' => 5.5,
                'description' => 'Motor matic dengan desain sporty.',
                'image' => 'motorcycles/aerox-155.jpg',
            ],
            [
                'category' => 'Matic',
                'brand' => 'Yamaha',
                'name' => 'Yamaha NMAX 155',
                'plate_number' => 'DEMO-004',
                'price_per_day' => 120000,
                'tank_capacity' => 7.1,
                'description' => 'Motor matic yang nyaman untuk perjalanan jauh.',
                'image' => 'motorcycles/nmax-155.jpg',
            ],
            [
                'category' => 'Cub',
                'brand' => 'Honda',
                'name' => 'Honda Supra X 125',
                'plate_number' => 'DEMO-005',
                'price_per_day' => 65000,
                'tank_capacity' => 4.0,
                'description' => 'Motor bebek yang praktis dan ekonomis.',
                'image' => 'motorcycles/supra-x-125.jpg',
            ],
            [
                'category' => 'Sport',
                'brand' => 'Yamaha',
                'name' => 'Yamaha R15',
                'plate_number' => 'DEMO-006',
                'price_per_day' => 150000,
                'tank_capacity' => 11.0,
                'description' => 'Motor sport dengan tampilan modern.',
                'image' => 'motorcycles/r15.jpg',
            ],
        ];

        DB::transaction(function () use ($motorcycles) {
            foreach ($motorcycles as $motorcycle) {
                $category = Category::where(
                    'name',
                    $motorcycle['category']
                )->firstOrFail();

                $brand = Brand::where(
                    'name',
                    $motorcycle['brand']
                )->firstOrFail();

                Motorcycle::withTrashed()->firstOrCreate(
                    [
                        'plate_number' => $motorcycle['plate_number'],
                    ],
                    [
                        'category_id' => $category->id,
                        'brand_id' => $brand->id,
                        'name' => $motorcycle['name'],
                        'price_per_day' => $motorcycle['price_per_day'],
                        'tank_capacity' => $motorcycle['tank_capacity'],
                        'description' => $motorcycle['description'],
                        'image' => $motorcycle['image'],
                        'status' => 'active',
                    ]
                );
            }
        });
    }
}
