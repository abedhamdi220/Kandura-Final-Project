<?php

namespace Database\Seeders;

use App\Models\Size;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SizeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sizes = [
            ['code' => 'XS',  'name' => ['en' => 'Extra Small', 'ar' => 'صغير جداً']],
            ['code' => 'S',   'name' => ['en' => 'Small', 'ar' => 'صغير']],
            ['code' => 'M',   'name' => ['en' => 'Medium', 'ar' => 'متوسط']],
            ['code' => 'L',   'name' => ['en' => 'Large', 'ar' => 'كبير']],
            ['code' => 'XL',  'name' => ['en' => 'Extra Large', 'ar' => 'كبير جداً']],
            ['code' => 'XXL', 'name' => ['en' => 'Double XL', 'ar' => 'كبير جداً جداً']],
        ];
        foreach ($sizes as $size) {
            Size::firstOrCreate(['code' => $size['code']], $size);
        }
    }
}
