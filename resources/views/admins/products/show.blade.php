@extends('admins.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">عرض المنتج</h3>
            <div class="card-tools">
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-secondary">رجوع</a>
                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-info">تعديل</a>
                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm-delete="true" data-confirm-message="هل أنت متأكد من حذف هذا المنتج؟" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-group">
                        <label>اسم المنتج</label>
                        <input type="text" class="form-control" value="{{ $product->name }}" readonly>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="form-group">
                        <label>السعر</label>
                        <input type="text" class="form-control" value="{{ $product->price }}" readonly>
                    </div>
                </div>

                <div class="col-md-12 mb-3">
                    <div class="form-group">
                        <label>الوصف</label>
                        <textarea class="form-control" rows="4" readonly>{{ $product->des }}</textarea>
                    </div>
                </div>
            </div>

            <hr>

            <h5 class="mb-3">صور المنتج</h5>
            @if($images->isNotEmpty())
                <div class="row">
                    @foreach($images as $image)
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card">
                                <img src="{{ $image->getUrl() }}" alt="{{ $product->name }}" class="img-fluid" style="width:100%;height:220px;object-fit:cover;">
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info mb-0">لا توجد صور لهذا المنتج.</div>
            @endif
        </div>
    </div>
@endsection

