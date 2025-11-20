<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $cities = [
            [
                'en' => 'Damascus',
                'ar' => 'دمشق'
            ],
            [
                'en' => 'Aleppo',
                'ar' => 'حلب'
            ],
            [
                'en' => 'Homs',
                'ar' => 'حمص'
            ],
            [
                'en' => 'Latakia',
                'ar' => 'اللاذقية'
            ],
            [
                'en' => 'Dubai',
                'ar' => 'دبي'
            ],
            [
                'en' => 'Riyadh',
                'ar' => 'الرياض'
            ],
        ];

        foreach ($cities as $cityData) {
            City::create([
                'name' => $cityData 
            ]);
        }
    }
}
