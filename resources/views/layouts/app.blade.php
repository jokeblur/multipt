<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Project Management System')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/permigastara-logo.png') }}">

    @include('layouts._display-scale')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        :root {
            --primary-color: #1a3a52;
            --secondary-color: #2d5f8d;
            --accent-color: #0084d6;
            --light-bg: #f8f9fa;
            --border-color: #e0e0e0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            /* 125vh fills the viewport at 80% root zoom. */
            height: 125vh;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 0;
            overflow-y: auto;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
        }

        .sidebar-header .logo {
            font-size: 13px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sidebar-header .logo img {
            width: 38px;
            height: 38px;
            flex: 0 0 auto;
            object-fit: cover;
            border-radius: 50%;
            background: white;
        }

        .sidebar-header .logo-text {
            line-height: 1.2;
            white-space: nowrap;
        }

        .sidebar.collapsed .logo-text {
            display: none;
        }

        .sidebar-menu {
            padding: 20px 0;
            list-style: none;
        }

        .sidebar-menu li {
            margin: 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left-color: var(--accent-color);
        }

        .sidebar-menu a i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
            font-size: 16px;
        }

        .sidebar.collapsed .sidebar-menu a span {
            display: none;
        }

        .sidebar.collapsed .sidebar-menu a {
            justify-content: center;
            padding: 12px;
        }

        .sidebar-menu .menu-title {
            padding: 10px 20px;
            font-size: 11px;
            font-weight: bold;
            color: rgba(255, 255, 255, 0.4);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar.collapsed .menu-title {
            display: none;
        }

        .topbar {
            position: fixed;
            top: 0;
            left: 260px;
            right: 0;
            height: 70px;
            background: white;
            border-bottom: 1px solid var(--border-color);
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 999;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .topbar.sidebar-collapsed {
            left: 80px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .toggle-sidebar {
            background: none;
            border: none;
            font-size: 20px;
            color: var(--primary-color);
            cursor: pointer;
            padding: 0;
        }

        .breadcrumb-wrapper .breadcrumb {
            margin: 0;
            background: transparent;
            padding: 0;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-bell {
            position: relative;
            cursor: pointer;
            font-size: 18px;
            color: var(--primary-color);
        }

        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: bold;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .user-name {
            max-width: 160px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 13px;
            font-weight: bold;
            color: var(--primary-color);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
        }

        .content-wrapper {
            margin-left: 260px;
            margin-top: 70px;
            padding: 30px;
            transition: all 0.3s ease;
            min-height: calc(125vh - 70px);
        }

        .content-wrapper.sidebar-collapsed {
            margin-left: 80px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 28px;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: var(--light-bg);
            border-bottom: 1px solid var(--border-color);
            font-weight: bold;
            color: var(--primary-color);
        }

        .btn-primary {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }

        .btn-primary:hover {
            background-color: #0066a1;
            border-color: #0066a1;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            border-left: 4px solid var(--accent-color);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .stat-card .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: var(--primary-color);
            margin: 10px 0;
        }

        .stat-card .stat-label {
            font-size: 13px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 60px;
            }

            .topbar {
                left: 60px;
                padding: 0 15px;
            }

            .topbar-right {
                gap: 12px;
            }

            .user-name {
                max-width: 80px;
            }

            .content-wrapper {
                margin-left: 60px;
            }

            .sidebar-menu a span {
                display: none !important;
            }

            .topbar-left .breadcrumb-wrapper {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .user-name {
                display: none;
            }
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border-radius: 6px;
        }

        .dropdown-item:hover {
            background-color: var(--light-bg);
            color: var(--accent-color);
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <img src="{{ asset('images/permigastara-logo.png') }}" alt="" aria-hidden="true">
                <span class="logo-text">PERMIGASTARA</span>
            </div>
            <button class="toggle-sidebar" id="toggleSidebar">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <ul class="sidebar-menu">
            @auth
                @if(auth()->user()->hasRole('super_admin'))
                    <li class="menu-title">Main</li>
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ request()->route()->getName() === 'dashboard' ? 'active' : '' }}">
                            <i class="fas fa-th-large"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="menu-title">Management</li>
                    <li>
                        <a href="{{ route('companies.index') }}" class="{{ request()->routeIs('companies.*') ? 'active' : '' }}">
                            <i class="fas fa-building"></i>
                            <span>Perusahaan</span>
                        </a>
                    </li>
                    @can('viewAny', App\Models\Project::class)
                        <li>
                            <a href="{{ route('projects.index') }}" class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">
                                <i class="fas fa-tasks"></i>
                                <span>Proyek</span>
                            </a>
                        </li>
                    @endcan
                    <li>
                        <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i>
                            <span>Pengguna</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('landing-media.index') }}" class="{{ request()->routeIs('landing-media.*') ? 'active' : '' }}">
                            <i class="fas fa-photo-film"></i>
                            <span>Media Landing Page</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('news.index') }}" class="{{ request()->routeIs('news.*') ? 'active' : '' }}">
                            <i class="fas fa-newspaper"></i>
                            <span>Berita</span>
                        </a>
                    </li>
                @else
                    <li class="menu-title">Menu</li>
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ request()->route()->getName() === 'dashboard' ? 'active' : '' }}">
                            <i class="fas fa-th-large"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    @can('viewAny', App\Models\Project::class)
                        <li>
                            <a href="{{ route('projects.index') }}" class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">
                                <i class="fas fa-tasks"></i>
                                <span>Proyek</span>
                            </a>
                        </li>
                    @endcan
                    @can('create', App\Models\ProjectApplication::class)
                        <li>
                            <a href="{{ route('project-applications.index') }}" class="{{ request()->routeIs('project-applications.*') ? 'active' : '' }}">
                                <i class="fas fa-briefcase"></i>
                                <span>Proyek Tersedia</span>
                            </a>
                        </li>
                    @endcan
                @endif
                @can('view_reports')
                    <li>
                        <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <i class="fas fa-chart-bar"></i>
                            <span>Laporan</span>
                        </a>
                    </li>
                @endcan
                <li>
                    <a href="{{ route('notifications.index') }}" class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                        <i class="fas fa-bell"></i>
                        <span>Notifikasi</span>
                    </a>
                </li>
            @endauth
        </ul>
    </aside>

    <!-- Topbar -->
    <nav class="topbar" id="topbar">
        <div class="topbar-left">
            <div class="breadcrumb-wrapper">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        @if(request()->route()->getName() !== 'dashboard')
                            <li class="breadcrumb-item active">@yield('breadcrumb', 'Page')</li>
                        @endif
                    </ol>
                </nav>
            </div>
        </div>

        <div class="topbar-right">
            @auth
                <a href="{{ route('notifications.index') }}" class="notification-bell text-decoration-none" aria-label="Notifikasi">
                    <i class="fas fa-bell"></i>
                    @if ($unreadNotificationCount > 0)
                        <span class="notification-badge" aria-label="{{ $unreadNotificationCount }} notifikasi belum dibaca">
                            {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                        </span>
                    @endif
                </a>

                <div class="dropdown">
                    <div class="user-menu" data-bs-toggle="dropdown" aria-label="Menu {{ auth()->user()->name }}">
                        <div class="user-name">
                            {{ auth()->user()->name }}
                        </div>
                        <div class="user-avatar">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                    </div>

                    <ul class="dropdown-menu dropdown-menu-end">
                        @can('view_company_profile')
                            @if (auth()->user()->company_id !== null)
                                <li>
                                    <a class="dropdown-item" href="{{ route('company-profile.edit') }}" data-modal-form data-modal-title="Profil Perusahaan">
                                        <i class="fas fa-building" aria-hidden="true"></i> Profil Perusahaan
                                    </a>
                                </li>
                            @endif
                        @endcan
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt" aria-hidden="true"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="logout-form">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-sign-out-alt" aria-hidden="true"></i> Logout
                    </button>
                </form>
            @endauth
        </div>
    </nav>

    <!-- Content Wrapper -->
    <div class="content-wrapper" id="contentWrapper">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="formModalTitle"></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" id="formModalBody" aria-live="polite"></div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

    <script>
        // Toggle Sidebar
        const toggleBtns = document.querySelectorAll('.toggle-sidebar');
        const sidebar = document.getElementById('sidebar');
        const topbar = document.getElementById('topbar');
        const contentWrapper = document.getElementById('contentWrapper');

        toggleBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                topbar.classList.toggle('sidebar-collapsed');
                contentWrapper.classList.toggle('sidebar-collapsed');
            });
        });

        // Store sidebar state
        document.addEventListener('DOMContentLoaded', () => {
            const sidebarState = localStorage.getItem('sidebarCollapsed');
            if (sidebarState === 'true') {
                sidebar.classList.add('collapsed');
                topbar.classList.add('sidebar-collapsed');
                contentWrapper.classList.add('sidebar-collapsed');
            }
        });

        sidebar.addEventListener('transitionend', () => {
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sidebarCollapsed', isCollapsed);
        });

        // Confirm delete
        function confirmDelete(url, name = 'item') {
            Swal.fire({
                title: 'Hapus ' + name + '?',
                text: 'Tindakan ini tidak dapat dibatalkan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        }
    </script>

    @vite('resources/js/app.js')
    @stack('scripts')
</body>
</html>
