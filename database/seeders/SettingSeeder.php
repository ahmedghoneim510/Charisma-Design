<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('settings')->updateOrInsert(
            ['key' => 'terms'],
            ['value' => json_encode([
                'ar' => 'الشروط والأحكام',
                'en' => 'Terms and Conditions'
            ])]
        );
        DB::table('settings')->updateOrInsert(
            ['key' => 'phone'],
            ['value' =>  json_encode(['01004054291'])]
        );
        DB::table('settings')->updateOrInsert(
            ['key' => 'transfer-number'],
            ['value' =>  json_encode(['01066353003'])]
        );

        DB::table('settings')->updateOrInsert(
            ['key' => 'about-us'],
            ['value' => json_encode([
                'ar' => 'من نحن',
                'en' => 'About Us'
            ])]
        );

        DB::table('settings')->updateOrInsert(
            ['key' => 'about-app'],
            ['value' => json_encode([
                'ar' => 'عن التطبيق',
                'en' => 'About App'
            ])]
        );

        DB::table('settings')->updateOrInsert(
            ['key' => 'about-package'],
            ['value' => json_encode([
                'ar' => 'عن الحزمة',
                'en' => 'About Package'
            ])]
        );

        DB::table('settings')->updateOrInsert(
            ['key' => 'customer-reviews'],
            ['value' => json_encode([
                'ar' => 'اراء العملاء',
                'en' => 'Customer Reviews'
            ])]
        );

        DB::table('settings')->updateOrInsert(
            ['key' => 'app_links'],
            ['value' => json_encode([
                'android' => 'https://google.com',
                'ios' => 'https://apple.com'
            ])]
        );
        DB::table('settings')->updateOrInsert(
            ['key' => 'privacy'],
            ['value' => json_encode([
                'ar' => 'سياسة الخصوصية',
                'en' => 'Privacy Policy'
            ])]
        );
    }
}
