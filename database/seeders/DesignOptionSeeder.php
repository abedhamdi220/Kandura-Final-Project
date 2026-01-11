<?php

namespace Database\Seeders;

use App\Enums\DesignOptionType;
use App\Models\DesignOption;
use Illuminate\Database\Seeder;

class DesignOptionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. الألوان (Colors) - تم التركيز على الألوان الرسمية (الشتوية والصيفية)
        $colors = [
            ['en' => 'White', 'ar' => 'أبيض'],
            ['en' => 'Off-White (Cream)', 'ar' => 'سكري (كريمي)'],
            ['en' => 'Warm Beige', 'ar' => 'بيج دافئ'],
            ['en' => 'Light Yellow (Zafrani)', 'ar' => 'أصفر زعفراني'],
            ['en' => 'Light Grey', 'ar' => 'رمادي فاتح'],
            ['en' => 'Dark Grey', 'ar' => 'رمادي غامق'],
            ['en' => 'Navy Blue', 'ar' => 'كحلي'],
            ['en' => 'Brown', 'ar' => 'بني'],
            ['en' => 'Black', 'ar' => 'أسود'],
        ];

        foreach ($colors as $color) {
            DesignOption::firstOrCreate([
                'type' => DesignOptionType::COLOR,
                'name->en' => $color['en'],
            ], [
                'name' => $color,
                'price_adjustment' => 0,
                'is_active' => true,
            ]);
        }

        // 2. الأقمشة (Fabrics) - خيارات واقعية للكندورة (ياباني، مخلوط، صوف)
        $fabrics = [
            ['en' => 'Japanese Spun (Premium)', 'ar' => 'سبن ياباني (فاخر)'],
            ['en' => 'Mixed Cotton', 'ar' => 'قطن مخلوط'],
            ['en' => 'Polyester (Soft)', 'ar' => 'بوليستر (ناعم)'],
            ['en' => 'Toyobo', 'ar' => 'تويوبو'],
            ['en' => 'Fine Wool (Winter)', 'ar' => 'صوف ناعم (شتوي)'],
        ];

        foreach ($fabrics as $fabric) {
            DesignOption::firstOrCreate([
                'type' => DesignOptionType::FABRIC,
                'name->en' => $fabric['en'],
            ], [
                'name' => $fabric,
                'price_adjustment' => 0, // يمكن تعديل السعر لاحقاً
                'is_active' => true,
            ]);
        }

        // 3. الياقة (Collars) - أنواع التفصيل الخليجي
        $collars = [
            ['en' => 'Round (Emirati Style)', 'ar' => 'دائري (إماراتي)'],
            ['en' => 'High Neck (Saudi Style)', 'ar' => 'مرتفع (سعودي)'],
            ['en' => 'Shirt Collar (Kuwaiti Style)', 'ar' => 'قلبة قميص (كويتي)'],
        ];

        foreach ($collars as $collar) {
            DesignOption::firstOrCreate([
                'type' => DesignOptionType::COLLAR,
                'name->en' => $collar['en'],
            ], [
                'name' => $collar,
                'price_adjustment' => 0,
                'is_active' => true,
            ]);
        }

        // 4. الأكمام (Sleeves) - سادة وكبك
        $sleeves = [
            ['en' => 'Standard Loose', 'ar' => 'سادة (وسيع)'],
            ['en' => 'Cuff (Kabuk)', 'ar' => 'كبك'],
        ];

        foreach ($sleeves as $sleeve) {
            DesignOption::firstOrCreate([
                'type' => DesignOptionType::SLEEVE,
                'name->en' => $sleeve['en'],
            ], [
                'name' => $sleeve,
                'price_adjustment' => 0,
                'is_active' => true,
            ]);
        }
        
        // 5. الأزرار (Buttons)
        $buttons = [
            ['en' => 'Hidden', 'ar' => 'مخفي'],
            ['en' => 'Visible (Plastic)', 'ar' => 'ظاهر (بلاستيك)'],
            ['en' => 'Visible (Fabric Covered)', 'ar' => 'ظاهر (مغلف قماش)'],
            ['en' => 'Snap Button (Press)', 'ar' => 'كبس (طقطق)'],
        ];

        foreach ($buttons as $button) {
            DesignOption::firstOrCreate([
                'type' => DesignOptionType::BUTTON,
                'name->en' => $button['en'],
            ], [
                'name' => $button,
                'price_adjustment' => 0,
                'is_active' => true,
            ]);
        }
    }
}