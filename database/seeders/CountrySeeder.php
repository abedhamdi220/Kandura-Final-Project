<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
       

        $countries = [
            ['code' => 'AE', 'name' => ['en' => 'United Arab Emirates', 'ar' => 'الإمارات العربية المتحدة'], 'is_default' => true],
            ['code' => 'SA', 'name' => ['en' => 'Saudi Arabia', 'ar' => 'المملكة العربية السعودية'], 'is_default' => false],
            ['code' => 'KW', 'name' => ['en' => 'Kuwait', 'ar' => 'الكويت'], 'is_default' => false],
            ['code' => 'QA', 'name' => ['en' => 'Qatar', 'ar' => 'قطر'], 'is_default' => false],
            ['code' => 'BH', 'name' => ['en' => 'Bahrain', 'ar' => 'البحرين'], 'is_default' => false],
            ['code' => 'OM', 'name' => ['en' => 'Oman', 'ar' => 'سلطنة عمان'], 'is_default' => false],
            ['code' => 'EG', 'name' => ['en' => 'Egypt', 'ar' => 'مصر'], 'is_default' => false],
            ['code' => 'US', 'name' => ['en' => 'United States', 'ar' => 'الولايات المتحدة'], 'is_default' => false],
            ['code' => 'GB', 'name' => ['en' => 'United Kingdom', 'ar' => 'المملكة المتحدة'], 'is_default' => false],
        ];

        foreach ($countries as $country) {
            Country::create($country);
        }
    }
}