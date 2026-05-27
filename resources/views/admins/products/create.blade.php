@extends('admins.layouts.app')

@section('content')
    <div class="container p-4">


        <div class="card p-4">
            <h1 style="margin-top:0">إضافة منتج</h1>
        </div>

        <div class="card p-4">
            <form action="{{ route('admin.products.store') }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="name">اسم المنتج</label>
                    <input id="name" name="name" value="{{ old('name') }}" class="form-control" required
                           maxlength="255">
                    @error('name')
                    <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="des">وصف المنتج</label>
                    <textarea id="des" name="des" class="form-control">{{ old('des') }}</textarea>
                    @error('des')
                    <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="price">السعر</label>
                    <input id="price" name="price" type="number" step="0.01" value="{{ old('price') }}"
                           class="form-control" required>
                    @error('price')
                    <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>الصور</label>
                    <div id="productImagesDropzone" class="dropzone">
                        <div class="dz-message">اسحب الصور هنا أو اضغط للتحميل</div>
                        <input type="file" name="images[]" multiple style="margin-top:10px;" accept="image/*">
                    </div>
                    @error('images')
                    <div class="text-danger">{{ $message }}</div> @enderror
                    @error('images.*')
                    <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <button class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    @parent
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.Dropzone) {
                Dropzone.autoDiscover = false;
                var dzEl = document.querySelector('#productImagesDropzone');
                if (dzEl) {
                    new Dropzone(dzEl, {
                        url: '#',
                        autoProcessQueue: false,
                        uploadMultiple: true,
                        parallelUploads: 10,
                        addRemoveLinks: true,
                        paramName: 'images[]',
                        acceptedFiles: 'image/*'
                    });
                }
            }
        });
    </script>
@endsection


