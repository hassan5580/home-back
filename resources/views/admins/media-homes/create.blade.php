@extends('admins.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>إضافة عنصر وسائط</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title mb-0">بيانات العنصر</h3>
                </div>
                <div class="card-body">
                    @include('admins.media-homes._form', [
                        'action' => route('admin.media-homes.store'),
                        'method' => 'POST',
                        'mediaHome' => $mediaHome,
                    ])
                </div>
            </div>
        </div>
    </section>
@endsection

