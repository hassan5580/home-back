@extends('admins.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>وسائط الصفحة الرئيسية</h1>
                </div>
                <div class="col-sm-6 text-sm-right">
                    <a href="{{ route('admin.media-homes.create') }}" class="btn btn-primary btn-sm">إضافة عنصر جديد</a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title mb-0">جميع العناصر</h3>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>الحالة</th>
                            <th>تاريخ الإنشاء</th>
                            <th>الإجراءات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($mediaHomes as $mediaHome)
                            <tr>
                                <td>{{ $mediaHome->id }}</td>
                                <td>{{ $mediaHome->name }}</td>
                                <td>
                                    @if($mediaHome->status)
                                        <span class="badge badge-success">مفعل</span>
                                    @else
                                        <span class="badge badge-secondary">غير مفعل</span>
                                    @endif
                                </td>
                                <td>{{ $mediaHome->created_at ? $mediaHome->created_at->format('Y-m-d H:i') : '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.media-homes.show', $mediaHome) }}" class="btn btn-sm btn-info">عرض</a>
                                    <a href="{{ route('admin.media-homes.edit', $mediaHome) }}" class="btn btn-sm btn-primary">تعديل</a>
                                    <form method="POST" action="{{ route('admin.media-homes.destroy', $mediaHome) }}" data-confirm-delete="true" data-confirm-message="هل أنت متأكد من حذف هذا العنصر؟" style="display: inline; margin-left: 5px;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">لا توجد عناصر حاليًا</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

