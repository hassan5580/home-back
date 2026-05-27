<?php

namespace Database\Seeders;

use App\Models\MediaHome;
use Illuminate\Database\Seeder;

class MediaHomeSeeder extends Seeder
{
    public function run(): void
    {
        $mediaHomes = [
            ['name' => 'Home Banner 1', 'status' => true],
            ['name' => 'Home Banner 2', 'status' => true],
            ['name' => 'Promo Slider', 'status' => false],
            ['name' => 'Featured Block', 'status' => true],
        ];

        foreach ($mediaHomes as $index => $mediaHome) {
            MediaHome::query()->updateOrCreate(
                ['name' => $mediaHome['name']],
                $mediaHome + ['created_at' => now()->subDays($index + 1), 'updated_at' => now()->subDays($index + 1)]
            );
        }
    }
}

