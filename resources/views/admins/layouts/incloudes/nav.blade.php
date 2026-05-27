<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links (in RTL, actually appears on right) -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
    </ul>

    <!-- Center navbar content -->
    <div class="navbar-nav pl-2">
        <!-- Breadcrumb or titles can go here -->
    </div>

    <!-- Right navbar links (in RTL, actually appears on left) -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link p-2" style="padding: 0.5rem 1rem;" data-toggle="dropdown" href="#" role="button">
                <i class="fas fa-user"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-lg  p-3">
                <h4 class="h4 mb-0"><strong>{{ auth()->user()->name ?? 'Admin' }}</strong></h4>
                <div class="mb-3">{{ auth()->user()->email ?? 'admin@example.com' }}</div>
                <div class="dropdown-divider"></div>
                <a href="{{ route('admin.settings.index') }}" class="dropdown-item">
                    <i class="fas fa-user-cog" style="margin-right: 0.5rem;"></i> الإعدادات
                </a>
                <div class="dropdown-divider"></div>

                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('admin.logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt" style="margin-right: 0.5rem;"></i> تسجيل الخروج
                    </button>
                </form>
            </div>
        </li>
    </ul>
</nav>