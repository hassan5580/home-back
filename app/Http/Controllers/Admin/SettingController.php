<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdateSettingRequest;
use App\Models\Setting;
use App\Utilts\ImageManager;
use Illuminate\Support\Facades\DB;
use Throwable;

class SettingController extends AdminController
{
    use ImageManager;

    public function index()
    {
        $setting = Setting::query()->first();
        if (! $setting) {
            // create default record if not exists
            $setting = Setting::query()->create([
                'site_name' => 'Home',
                'logo' => null,
                'favicon' => null,
                'country' => 'cairo',
                'state' => 'cairo',
                'city' => 'cairo',
                'address' => '10 street 10',
                'latitude' => null,
                'longitude' => null,
                'phone' => '+201111111111',
                'email' => ['test@g.com'],
            ]);
        }

        return view('admins.settings.index', compact('setting'));
    }

    public function update(UpdateSettingRequest $request, Setting $setting)
    {

        try {
            DB::transaction(function () use ($request, $setting) {
                $data = $request->validated();
                $setting->update($data);
                if ($request->has('logo')) {
                    $this->uploadSingleImage($request, 'logo', $setting, 'logo-setting', 'settings');
                }
                if ($request->has('favicon')) {
                    $this->uploadSingleImage($request, 'favicon', $setting, 'favicon-setting', 'settings');
                }

            });

            return $this->successRedirect('تم تحديث البيانات بنجاح', 'admin.settings.index');
        } catch (Throwable $throwable) {
            report($throwable);
            return $this->errorBack('حدث خطأ أثناء تنفيذ العملية');
        }
    }
}





