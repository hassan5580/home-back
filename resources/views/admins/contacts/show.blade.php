@extends('admins.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>تفاصيل الرسالة</h1>
                </div>
                <div class="col-sm-6 text-sm-right">
                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary btn-sm">رجوع</a>
                    <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" data-confirm-delete="true" data-confirm-message="هل أنت متأكد من حذف هذه الرسالة؟" style="display: inline;">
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
            <div class="row">
                <div class="col-lg-8">
                    <div class="card card-primary card-outline">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                            <h3 class="card-title mb-0">{{ $contact->subject ?? 'بدون عنوان' }}</h3>
                            @if($contact->status === 'read')
                                <span class="badge badge-success mt-2 mt-sm-0">مقروءة</span>
                            @else
                                <span class="badge badge-warning mt-2 mt-sm-0">غير مقروءة</span>
                            @endif
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">اسم المرسل</label>
                                    <input type="text" class="form-control" value="{{ $contact->name }}" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">الإيميل</label>
                                    <input type="text" class="form-control" value="{{ $contact->email }}" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">الهاتف</label>
                                    <input type="text" class="form-control" value="{{ $contact->phone ?? '-' }}" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold">تاريخ الإرسال</label>
                                    <input type="text" class="form-control" value="{{ optional($contact->created_at)->format('Y-m-d H:i') }}" readonly>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="font-weight-bold">نص الرسالة</label>
                                    <div class="form-control" style="min-height: 180px; white-space: pre-wrap; background-color: #f8f9fa;">{{ $contact->message }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card card-info card-outline">
                        <div class="card-header">
                            <h3 class="card-title mb-0">بيانات إضافية</h3>
                        </div>
                        <div class="card-body">
                            <p class="mb-2"><strong>آخر تحديث:</strong> {{ optional($contact->updated_at)->format('Y-m-d H:i') }}</p>
                            <p class="mb-2"><strong>القيمة:</strong> {{ $contact->amount ?? '-' }}</p>
                            <p class="mb-2"><strong>نوع الكرتون:</strong> {{ $contact->carton_type ?? '-' }}</p>
                            <p class="mb-0"><strong>نوع الطباعة:</strong> {{ $contact->print_type ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

