<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Country;
use Illuminate\Database\Seeder;

class CitySeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $uae = Country::where('code', 'AE')->first();

        if (!$uae) {
            $this->command->error("Country UAE (AE) not found. Please run CountrySeeder first.");
            return;
        }

        $cities = [
            ['en' => 'Abu Dhabi', 'ar' => 'أبو ظبي'],
            ['en' => 'Dubai', 'ar' => 'دبي'],
            ['en' => 'Sharjah', 'ar' => 'الشارقة'],
            ['en' => 'Ajman', 'ar' => 'عجمان'],
            ['en' => 'Umm Al Quwain', 'ar' => 'أم القيوين'],
            ['en' => 'Ras Al Khaimah', 'ar' => 'رأس الخيمة'],
            ['en' => 'Fujairah', 'ar' => 'الفجيرة'],
            ['en' => 'Al Ain', 'ar' => 'العين'],
            ['en' => 'Khor Fakkan', 'ar' => 'خورفكان'],
        ];

        foreach ($cities as $cityData) {
            City::firstOrCreate([
                'name->en' => $cityData['en'],
                'country_id' => $uae->id
            ], [
                'name' => $cityData,
                'country_id' => $uae->id
            ]);
        }
    }
}