@extends('admins.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">المنتجات</h3>
            <div class="card-tools">
                <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-primary">إضافة منتج</a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>السعر</th>
                        <th>الحالة</th>
                        <th>تاريخ الإنشاء</th>
                        <th>الإجراءات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->price }}</td>
                            <td>
                                @if($product->status)
                                    <span class="badge badge-success">مفعل</span>
                                @else
                                    <span class="badge badge-secondary">غير مفعل</span>
                                @endif
                            </td>
                            <td>{{ $product->created_at->format('Y-m-d') }}</td>
                            <td>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-info">تعديل</a>
                                <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-secondary">عرض</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm-delete="true" data-confirm-message="هل أنت متأكد من حذف هذا المنتج؟" style="display: inline; margin-left: 5px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">لا توجد منتجات</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection


