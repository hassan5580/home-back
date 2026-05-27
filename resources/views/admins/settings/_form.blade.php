@php
    $settingEmail = is_array(data_get($setting, 'email')) ? (data_get($setting, 'email.0') ?? '') : data_get($setting, 'email', '');
@endphp

<form action="{{ route('admin.settings.update', $setting) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="site_name">اسم الموقع</label>
                <input type="text" id="site_name" name="site_name" class="form-control"
                       value="{{ old('site_name', $setting->site_name) }}" maxlength="255" required>
                @error('site_name')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="phone">رقم الهاتف</label>
                <input type="text" id="phone" name="phone" class="form-control"
                       value="{{ old('phone', $setting->phone) }}" maxlength="30" required>
                @error('phone')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" class="form-control"
                       value="{{ old('email', $settingEmail) }}" required>
                @error('email')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="address">العنوان</label>
                <input type="text" id="address" name="address" class="form-control"
                       value="{{ old('address', $setting->address) }}" required>
                @error('address')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label for="country">الدولة</label>
                <input type="text" id="country" name="country" class="form-control"
                       value="{{ old('country', $setting->country) }}" maxlength="255" required>
                @error('country')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label for="state">المحافظة / الولاية</label>
                <input type="text" id="state" name="state" class="form-control"
                       value="{{ old('state', $setting->state) }}" maxlength="255" required>
                @error('state')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label for="city">المدينة</label>
                <input type="text" id="city" name="city" class="form-control"
                       value="{{ old('city', $setting->city) }}" maxlength="255" required>
                @error('city')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="latitude">خط العرض</label>
                <input type="number" step="0.00000001" id="latitude" name="latitude" class="form-control"
                       value="{{ old('latitude', $setting->latitude) }}">
                @error('latitude')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="longitude">خط الطول</label>
                <input type="number" step="0.00000001" id="longitude" name="longitude" class="form-control"
                       value="{{ old('longitude', $setting->longitude) }}">
                @error('longitude')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="facebook">فيسبوك</label>
                <input type="url" id="facebook" name="facebook" class="form-control"
                       value="{{ old('facebook', $setting->facebook) }}">
                @error('facebook')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="instagram">إنستجرام</label>
                <input type="url" id="instagram" name="instagram" class="form-control"
                       value="{{ old('instagram', $setting->instagram) }}">
                @error('instagram')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="twitter">تويتر / إكس</label>
                <input type="url" id="twitter" name="twitter" class="form-control"
                       value="{{ old('twitter', $setting->twitter) }}">
                @error('twitter')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="whatsapp">واتساب</label>
                <input type="text" id="whatsapp" name="whatsapp" class="form-control"
                       value="{{ old('whatsapp', $setting->whatsapp) }}">
                @error('whatsapp')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>


        <div class="col-md-6">
            <div class="form-group">
                <label for="logo">الشعار</label>
                <input type="file" id="logo" name="logo" class="form-control-file" accept="image/*">
                @error('logo')
                <small class="text-danger">{{ $message }}</small>
                @enderror

                @if($setting->hasMedia('logo-setting'))
                    <div class="mt-3">
                        <img src="{{ $setting->getFirstMediaUrl('logo-setting') }}" alt="logo" class="img-thumbnail" style="max-height: 120px; object-fit: contain;">
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="favicon">الأيقونة</label>
                <input type="file" id="favicon" name="favicon" class="form-control-file" accept="image/*">
                @error('favicon')
                <small class="text-danger">{{ $message }}</small>
                @enderror

                @if($setting->hasMedia('favicon-setting'))
                    <div class="mt-3">
                        <img src="{{ $setting->getFirstMediaUrl('favicon-setting') }}" alt="favicon" class="img-thumbnail" style="max-height: 120px; object-fit: contain;">
                    </div>
                @endif
            </div>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
        </div>
    </div>
</form>



