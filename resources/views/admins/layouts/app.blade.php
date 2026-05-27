<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    @include('admins.layouts.incloudes.css')
</head>
<body class="hold-transition sidebar-mini" dir="rtl">
<!-- Site wrapper -->
<div class="wrapper">
    <!-- Navbar -->
    @include('admins.layouts.incloudes.nav')
    <!-- /.navbar -->
    <!-- Main Sidebar Container -->
    @include('admins.layouts.incloudes.sidebar')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        @yield('content')
    </div>
    <!-- /.content-wrapper -->

</div>
@include('admins.layouts.incloudes.script')
</body>
</html>