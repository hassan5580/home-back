<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\CreateMediaHomeRequest;
use App\Http\Requests\Admin\UpdateMediaHomeRequest;
use App\Models\MediaHome;
use App\Utilts\ImageManager;
use Illuminate\Support\Facades\DB;
use Throwable;

class MediaHomeController extends AdminController
{
    use ImageManager;

    public function index()
    {
        $mediaHomes = MediaHome::query()->latest()->paginate(15);

        return view('admins.media-homes.index', compact('mediaHomes'));
    }

    public function create()
    {
        $mediaHome = new MediaHome();

        return view('admins.media-homes.create', compact('mediaHome'));
    }

    public function show(MediaHome $mediaHome)
    {
        return view('admins.media-homes.show', compact('mediaHome'));
    }

    public function edit(MediaHome $mediaHome)
    {
        return view('admins.media-homes.edit', compact('mediaHome'));
    }

    public function store(CreateMediaHomeRequest $request)
    {
        try {
            DB::transaction(function () use ($request) {
                $mediaHome = MediaHome::query()->create([
                    'name' => $request->validated()['name'],
                    'status' => $request->boolean('status'),
                ]);

                if ($request->hasFile('video')) {
                    $this->uploadSingleImage($request, 'video', $mediaHome, 'videos-home', 'public');
                }

                if ($mediaHome->status) {
                    MediaHome::query()
                        ->whereKeyNot($mediaHome->id)
                        ->whereRaw('status = ?', [1])
                        ->update(['status' => false]);
                }
            });

            return $this->successRedirect('تم إضافة البيانات بنجاح', 'admin.media-homes.index');
        } catch (Throwable $throwable) {
            report($throwable);

            return $this->errorBack('حدث خطأ أثناء تنفيذ العملية');
        }
    }

    public function update(UpdateMediaHomeRequest $request, MediaHome $mediaHome)
    {
        try {
            DB::transaction(function () use ($request, $mediaHome) {
                $mediaHome->forceFill([
                    'name' => $request->validated()['name'],
                    'status' => $request->boolean('status'),
                ])->save();

                if ($request->hasFile('video')) {
                    $this->updateSingleImage($request, 'video', $mediaHome, 'videos-home', 'public');
                }

                if ($mediaHome->status) {
                    MediaHome::query()
                        ->whereKeyNot($mediaHome->id)
                        ->whereRaw('status = ?', [1])
                        ->update(['status' => false]);
                }
            });

            return $this->successRedirect('تم تحديث البيانات بنجاح', 'admin.media-homes.index');
        } catch (Throwable $throwable) {
            report($throwable);

            return $this->errorBack('حدث خطأ أثناء تنفيذ العملية');
        }
    }

    public function destroy(MediaHome $mediaHome)
    {
        try {
            DB::transaction(function () use ($mediaHome) {
                $mediaHome->delete();
            });

            return $this->successRedirect('تم حذف البيانات بنجاح', 'admin.media-homes.index');
        } catch (Throwable $throwable) {
            report($throwable);

            return $this->errorBack('حدث خطأ أثناء تنفيذ العملية');
        }
    }
}



