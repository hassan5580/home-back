<form action="{{ $action }}" method="post" enctype="multipart/form-data">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="name">اسم العنصر</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $mediaHome->name) }}" maxlength="255" required>
                @error('name')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group pt-4 mt-2">
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="status" name="status" value="1" {{ old('status', $mediaHome->status) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="status">مفعل</label>
                </div>
                @error('status')
                <small class="text-danger d-block mt-2">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-12">
            <div class="form-group">
                <label for="video">فيديو العنصر @if($method === 'POST')<span class="text-danger">*</span>@endif</label>
                <input type="file" id="video" name="video" class="form-control-file" accept="video/*" @if($method === 'POST') required @endif>
                <small class="form-text text-muted">اختر ملف فيديو (mp4, webm, ogg, avi, mov, mkv) - الحد الأقصى 4MB</small>
                @error('video')
                <small class="text-danger d-block mt-2">{{ $message }}</small>
                @enderror
            </div>
            @php
                $currentVideo = $mediaHome->getFirstMedia('videos-home');
            @endphp
            @if($currentVideo)
            <div class="alert alert-info">
                <strong>الفيديو الحالي:</strong> {{ $currentVideo->file_name }}
                <br>
                <small>الحجم: {{ number_format($currentVideo->size / 1024 / 1024, 2) }} MB</small>
            </div>
            @endif
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">حفظ</button>
            <a href="{{ route('admin.media-homes.index') }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </div>
</form>

