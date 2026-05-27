<?php

namespace App\Http\Controllers\Api\Setting;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingResource;
use App\Models\Setting;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    use ApiResponse;
    public function getSettings()
    {
        $settings = Setting::first();
        return $this->apiresponse('Settings retrieved successfully', 200, SettingResource::make($settings));
    }
}
