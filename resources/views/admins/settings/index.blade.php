@extends('admins.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>الإعدادات</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title mb-0">بيانات الموقع العامة</h3>
                </div>
                <div class="card-body">
                    @includeIf('admins.settings._form')
                </div>
            </div>
        </div>
    </section>
@endsection


