<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user (optional) -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-item">
                <!-- Add icons to the links using the .nav-icon class
                    with font-awesome or any other icon font library -->
                <li class="brand-text font-weight-light">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>لوحه التحكم</p>
                    </a>
                </li>

                <li class="brand-text font-weight-light nav-item">
                    <a href="{{ route('admin.media-homes.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-photo-video"></i>
                        <p>وسائط الصفحة الرئيسية</p>
                    </a>
                </li>


                <li class="brand-text font-weight-light nav-item">
                    <a href="{{ route('admin.products.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-tag"></i>
                        <p>المنتجات</p>
                    </a>
                </li>

                <li class="brand-text font-weight-light nav-item">
                    <a href="{{ route('admin.contacts.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-envelope"></i>
                        <p>الرسائل</p>
                    </a>
                </li>
                <li class="brand-text font-weight-light nav-item">
                    <a href="{{ route('admin.settings.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>الإعدادات</p>
                    </a>
                </li>


            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>