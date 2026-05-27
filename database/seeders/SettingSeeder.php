<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::query()->updateOrCreate(
            ['id' => 1],
            [
                'site_name' => 'Laravel Shop',
                'logo' => null,
                'favicon' => null,
                'country' => 'Egypt',
                'state' => 'Cairo',
                'city' => 'Nasr City',
                'address' => '10 Street 10',
                'latitude' => 30.044420,
                'longitude' => 31.235712,
                'phone' => '+201000000000',
                'email' => ['info@laravelshop.com'],
                'facebook' => 'https://www.facebook.com/laravelshop',
                'twitter' => 'https://www.twitter.com/laravelshop',
                'instagram' => 'https://www.instagram.com/laravelshop',
                'youtube' => 'https://www.youtube.com/laravelshop',
                'whatsapp' => '+201000000000',
            ]
        );
    }
}

