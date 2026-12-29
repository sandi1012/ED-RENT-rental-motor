<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            'Honda',
            'Yamaha',
            'Suzuki',
            'Kawasaki',
        ];

        foreach ($brands as $brand) {
            Brand::firstOrCreate([
                'name' => $brand,
            ]);
        }
    }
}
