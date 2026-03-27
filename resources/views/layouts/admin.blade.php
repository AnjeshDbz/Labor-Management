@php
    $theme = \App\Models\ThemeSetting::first() ?? new \App\Models\ThemeSetting();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Labor Management System | Dashboard</title>

    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&family=Open+Sans:wght@300;400;700&family=Inter:wght@300;400;700&family=Poppins:wght@300;400;700&display=swap">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Theme style (AdminLTE) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/overlayscrollbars/1.13.1/css/OverlayScrollbars.min.css">
    
    <style>
        :root {
            --primary-color: {{ $theme->primary_color }};
        }

        body {
            font-family: '{{ $theme->font_family }}', sans-serif !important;
        }

        @if($theme->font_size == 'small')
        body { font-size: 0.875rem; }
        @elseif($theme->font_size == 'large')
        body { font-size: 1.125rem; }
        @endif

        .bg-primary, .btn-primary, .card-primary:not(.card-outline)>.card-header, .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active, .sidebar-light-primary .nav-sidebar>.nav-item>.nav-link.active {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }

        .text-primary {
            color: var(--primary-color) !important;
        }
    </style>
    @yield('styles')
    <!-- DataTables Responsive -->
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap4.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed {{ $theme->layout_mode == 'dark' ? 'dark-mode' : '' }}">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-user"></i> {{ Auth::user()->name }}
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-{{ $theme->sidebar_color }}-primary elevation-4">
        <!-- Brand Logo -->
        <a href="{{ route('dashboard') }}" class="brand-link">
            <span class="brand-text font-weight-light">Labor Management</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                    @can('dashboard')
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    @endcan

                    @can('projects')
                    <li class="nav-item">
                        <a href="{{ route('projects.index') }}" class="nav-link {{ request()->is('projects*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-building"></i>
                            <p>Projects / Sites</p>
                        </a>
                    </li>
                    @endcan

                    @can('labour-categories')
                    <li class="nav-item">
                        <a href="{{ route('labour-categories.index') }}" class="nav-link {{ request()->is('labour-categories*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-th-list"></i>
                            <p>Labour Categories</p>
                        </a>
                    </li>
                    @endcan

                    @can('labours')
                    <li class="nav-item">
                        <a href="{{ route('labours.index') }}" class="nav-link {{ request()->is('labours*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-hard-hat"></i>
                            <p>Labours</p>
                        </a>
                    </li>
                    @endcan

                    @can('attendance')
                    <li class="nav-item">
                        <a href="{{ route('attendance.index') }}" class="nav-link {{ request()->is('attendance*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-clipboard-check"></i>
                            <p>Attendance</p>
                        </a>
                    </li>
                    @endcan

                    @can('wages')
                    <li class="nav-item">
                        <a href="{{ route('wages.index') }}" class="nav-link {{ request()->is('wages*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-money-bill-wave"></i>
                            <p>Wages</p>
                        </a>
                    </li>
                    @endcan

                    @can('advances')
                    <li class="nav-item">
                        <a href="{{ route('advances.index') }}" class="nav-link {{ request()->is('advances*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-hand-holding-usd"></i>
                            <p>Advances</p>
                        </a>
                    </li>
                    @endcan

                    @can('salaries')
                    <li class="nav-item">
                        <a href="{{ route('salaries.index') }}" class="nav-link {{ request()->is('salaries*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calculator"></i>
                            <p>Salaries / Payroll</p>
                        </a>
                    </li>
                    @endcan

                    @can('expenses')
                    <li class="nav-item">
                        <a href="{{ route('expenses.index') }}" class="nav-link {{ request()->is('expenses*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-wallet"></i>
                            <p>Expenses (Site Based)</p>
                        </a>
                    </li>
                    @endcan

                    @can('bills')
                    <li class="nav-item">
                        <a href="{{ route('bills.index') }}" class="nav-link {{ request()->is('bills*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-invoice"></i>
                            <p>Bill Records</p>
                        </a>
                    </li>
                    @endcan

                    @can('reports')
                    <li class="nav-item">
                        <a href="{{ route('reports.index') }}" class="nav-link {{ request()->is('reports*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>Reports</p>
                        </a>
                    </li>
                    @endcan

                    @canany(['users', 'theme-settings'])
                    <li class="nav-header">ADMINISTRATION</li>
                    @endcanany

                    @can('users')
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>User Management</p>
                        </a>
                    </li>
                    @endcan

                    @if(Auth::user()->isAdmin())
                    <li class="nav-item">
                        <a href="{{ route('permissions.index') }}" class="nav-link {{ request()->is('permissions*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-shield"></i>
                            <p>Role Permissions</p>
                        </a>
                    </li>
                    @endif

                    @can('theme-settings')
                    <li class="nav-item">
                        <a href="{{ route('theme.index') }}" class="nav-link {{ request()->is('theme-settings*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-palette"></i>
                            <p>Theme Settings</p>
                        </a>
                    </li>
                    @endcan

                </ul>
            </nav>
            <!-- /.sidebar-menu -->
        </div>
        <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('header', 'Dashboard')</h1>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success mt-2">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger mt-2">
                        {{ session('error') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <footer class="main-footer">
        <strong>&copy; {{ date('Y') }} Labor Management System.</strong>
        All rights reserved.
    </footer>

</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- DataTables Responsive -->
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap4.min.js"></script>
<!-- overlayScrollbars -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/overlayscrollbars/1.13.1/js/jquery.overlayScrollbars.min.js"></script>

@yield('scripts')
</body>
</html>
