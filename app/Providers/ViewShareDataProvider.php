<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;

class ViewShareDataProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $setting = Setting::query()->first();

        if (! $setting) {
            $setting = new Setting();
            $setting->forceFill([
                'site_name' => 'Home',
                'logo' => null,
                'favicon' => null,
                'country' => 'cairo',
                'state' => 'cairo',
                'city' => 'cairo',
                'address' => '10 street 10',
                'latitude' => 4515.8,
                'longitude' => 4515.8,
                'phone' => '+201111111111',
                'email' => ['test@g.com'],
                'facebook' => 'https://www.facebook.com',
                'twitter' => 'https://www.twitter.com',
                'instagram' => 'https://www.instagram.com',
                'youtube' => 'https://www.youtube.com',
                'whatsapp' => '+201111111111',
            ])->save();
        }

        view()->share('setting', $setting);
    }
}
