@extends('admins.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>رسائل تواصل معنا</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <h3 class="card-title mb-0">جميع الرسائل</h3>
                        <form method="get" class="d-flex gap-2 mt-2 mt-md-0">
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="بحث بالاسم أو البريد أو العنوان">
                            <button type="submit" class="btn btn-sm btn-primary ml-2">بحث</button>
                        </form>
                    </div>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="thead-light">
                        <tr>
                            <th>الاسم</th>
                            <th>الإيميل</th>
                            <th>الهاتف</th>
                            <th>عنوان الرسالة</th>
                            <th>حالة القراءة</th>
                            <th>تاريخ الإرسال</th>
                            <th>الإجراءات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($contacts as $contact)
                            <tr>
                                <td>{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ $contact->phone ?? '-' }}</td>
                                <td>{{ $contact->subject ?? '-' }}</td>
                                <td>
                                    @if($contact->status === 'read')
                                        <span class="badge badge-success">مقروءة</span>
                                    @elseif($contact->status === 'pending')
                                        <span class="badge badge-warning">غير مقروءة</span>
                                    @else
                                        <span class="badge badge-secondary">{{ $contact->status }}</span>
                                    @endif
                                </td>
                                <td>{{ $contact->created_at ? $contact->created_at->format('Y-m-d H:i') : '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-sm btn-info">عرض</a>
                                    <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" data-confirm-delete="true" data-confirm-message="هل أنت متأكد من حذف هذه الرسالة؟" style="display: inline; margin-left: 5px;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">لا توجد رسائل حاليًا</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer clearfix">
                    {{ $contacts->links() }}
                </div>
            </div>
        </div>
    </section>
@endsection

