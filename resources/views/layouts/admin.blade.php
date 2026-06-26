<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sistem Informasi Beasiswa GenBI')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --admin-navbar-height: 64px;
            --admin-sidebar-width: 250px;
        }

        body {
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        .admin-navbar {
            min-height: var(--admin-navbar-height);
            z-index: 1030;
        }

        .admin-logo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #0d6efd;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .admin-sidebar {
            width: var(--admin-sidebar-width);
            background-color: #fff;
            border-right: 1px solid #dee2e6;
        }

        .admin-sidebar-desktop {
            position: fixed;
            top: var(--admin-navbar-height);
            bottom: 0;
            left: 0;
            z-index: 1020;
            overflow-y: auto;
        }

        .admin-sidebar .nav-link {
            color: #495057;
            border-radius: 0.375rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.625rem;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            color: #0d6efd;
            background-color: #e7f1ff;
        }

        .admin-content {
            min-width: 0;
            padding-top: 1.5rem;
        }

        @media (min-width: 992px) {
            .admin-content {
                margin-left: var(--admin-sidebar-width);
                padding: 1.5rem;
            }
        }

        @media (max-width: 575.98px) {
            .admin-title {
                max-width: 190px;
                white-space: normal;
                line-height: 1.2;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary admin-navbar sticky-top shadow-sm">
        <div class="container-fluid">
            <button class="navbar-toggler d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebarMobile" aria-controls="adminSidebarMobile" aria-label="Buka sidebar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                <span class="admin-logo">BI</span>
                <span class="admin-title">Sistem Informasi Beasiswa GenBI</span>
            </a>

            <div class="dropdown ms-auto">
                <button class="btn btn-primary dropdown-toggle fw-semibold" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle me-1"></i>
                    {{ Auth::user()->name }}
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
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
        <div class="p-3">
            <nav class="nav flex-column gap-1">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">
                    <i class="bi bi-people"></i>
                    <span>Data Mahasiswa</span>
                </a>
                <a class="nav-link" href="#">
                    <i class="bi bi-file-earmark-arrow-up"></i>
                    <span>Import Excel</span>
                </a>
                <a class="nav-link" href="#">
                    <i class="bi bi-file-earmark-arrow-down"></i>
                    <span>Export Excel</span>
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
                <a class="nav-link" href="#">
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
</body>
</html>
