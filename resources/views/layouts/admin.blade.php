<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sistem Informasi Beasiswa GenBI')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @stack('styles')

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark admin-navbar sticky-top">
        <div class="container-fluid">
            <button class="navbar-toggler d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebarMobile" aria-controls="adminSidebarMobile" aria-label="Buka sidebar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <a class="navbar-brand d-flex align-items-center gap-4"
            href="{{ route('dashboard') }}">
            <img src="{{ asset('images/biputihh.png') }}"
                class="bi-logo"
                alt="Bank Indonesia">

                <div class="lh-sm">

            <div class="fw-bold text-white mb-1 navbar-title">
                Sistem Informasi Digitalisasi Database
            </div>

            <small class="text-white-50 navbar-subtitle">
                Penerima Beasiswa GenBI Kantor Perwakilan Bank Indonesia Tegal
            </small>

                </div>

            </a>

            <div class="dropdown ms-auto">

            <button class="btn admin-user d-flex align-items-center gap-3"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">

                    <div class="admin-avatar">

                        {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                    </div>

                    <div class="text-start d-none d-md-block">

                        <div class="admin-name">

                            {{ Auth::user()->name }}

                        </div>

                        <div class="admin-role">

                            Administrator

                        </div>

                    </div>

                    <i class="bi bi-chevron-down"></i>

                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow rounded-4 border-0">

                    <li>

                        <a class="dropdown-item py-2"
                        href="{{ route('profile.edit') }}">

                            <i class="bi bi-person me-2"></i>

                            Profil Saya

                        </a>

                    </li>

                    <li>

                        <a class="dropdown-item py-2"
                        href="{{ route('profile.edit') }}">

                            <i class="bi bi-pencil-square me-2"></i>

                            Edit Profil

                        </a>

                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>

                        <form method="POST"
                            action="{{ route('logout') }}">

                            @csrf

                            <button type="submit"
                                    class="dropdown-item text-danger">

                                <i class="bi bi-box-arrow-right me-2"></i>

                                Logout

                            </button>

                        </form>

                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <aside class="admin-sidebar admin-sidebar-desktop d-none d-lg-block">
        <div class="p-3 pt-4">
            <nav class="nav flex-column gap-1">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">
                    <i class="bi bi-people"></i>
                    <span>Data Mahasiswa</span>
                </a>
                <a class="nav-link {{ request()->routeIs('import.*') ? 'active' : '' }}" href="{{ route('import.index') }}">
                    <i class="bi bi-file-earmark-arrow-up"></i>
                    <span>Import Excel</span>
                </a>
            </nav>
        </div>
    </aside>

    <div class="offcanvas offcanvas-start admin-sidebar d-lg-none" tabindex="-1" id="adminSidebarMobile" aria-labelledby="adminSidebarMobileLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="adminSidebarMobileLabel">Menu Admin</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body p-3">
            <nav class="nav flex-column gap-1">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">
                    <i class="bi bi-people"></i>
                    <span>Data Mahasiswa</span>
                </a>
                <a class="nav-link {{ request()->routeIs('import.*') ? 'active' : '' }}" href="{{ route('import.index') }}">
                    <i class="bi bi-file-earmark-arrow-up"></i>
                    <span>Import Excel</span>
                </a>
                <a class="nav-link" href="#">
                    <i class="bi bi-file-earmark-arrow-down"></i>
                    <span>Export Excel</span>
                </a>
            </nav>
        </div>
    </div>

    <main class="admin-content">
    <div class="container-fluid">
        @yield('content')
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true
    });

    Toast.fire({
        icon: 'success',
        title: "{{ session('success') }}"
    });

});
</script>
@endif

@stack('scripts')

</body>
</html>