@extends('admins.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>عرض عنصر الوسائط</h1>
                </div>
                <div class="col-sm-6 text-sm-right">
                    <a href="{{ route('admin.media-homes.index') }}" class="btn btn-secondary btn-sm">رجوع</a>
                    <a href="{{ route('admin.media-homes.edit', $mediaHome) }}" class="btn btn-primary btn-sm">تعديل</a>
                    <form method="POST" action="{{ route('admin.media-homes.destroy', $mediaHome) }}" data-confirm-delete="true" data-confirm-message="هل أنت متأكد من حذف هذا العنصر؟" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>اسم العنصر</label>
                            <input type="text" class="form-control" value="{{ $mediaHome->name }}" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>الحالة</label>
                            <input type="text" class="form-control" value="{{ $mediaHome->status ? 'مفعل' : 'غير مفعل' }}" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>تاريخ الإنشاء</label>
                            <input type="text" class="form-control" value="{{ $mediaHome->created_at ? $mediaHome->created_at->format('Y-m-d H:i') : '-' }}" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>آخر تحديث</label>
                            <input type="text" class="form-control" value="{{ $mediaHome->updated_at ? $mediaHome->updated_at->format('Y-m-d H:i') : '-' }}" readonly>
                        </div>

                        <div class="col-12 mb-3">
                            <label>الفيديو</label>
                            @php
                                $video = $mediaHome->getFirstMedia('videos-home');
                            @endphp
                            @if($video)
                                <div class="card">
                                    <div class="card-body p-2">
                                        <video width="100%" height="400" controls style="max-width: 100%; border-radius: 5px;">
                                            <source src="{{ $video->getUrl() }}" type="video/mp4">
                                            متصفحك لا يدعم عنصر الفيديو.
                                        </video>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-warning">لا يوجد فيديو لهذا العنصر</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

