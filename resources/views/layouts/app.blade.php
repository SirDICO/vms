<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', config('app.name', 'Visitor Management System'))</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }
        
        .navbar-toggler {
            border: none;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        
        .dropdown-item {
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
        }
        
        .dropdown-item:hover {
            background-color: var(--light-color);
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--secondary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1.2rem;
        }
        
        .main-content {
            flex: 1;
            padding: 20px;
            background-color: #f8f9fa;
        }
        
        .page-header {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid var(--secondary-color);
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 20px;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .card-header {
            background-color: white;
            border-bottom: 2px solid var(--light-color);
            font-weight: 600;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0 !important;
        }
        
        .btn {
            border-radius: 6px;
            font-weight: 500;
            padding: 8px 20px;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
            transform: translateY(-2px);
        }
        
        .btn-success {
            background-color: var(--success-color);
            border-color: var(--success-color);
        }
        
        .btn-warning {
            background-color: var(--warning-color);
            border-color: var(--warning-color);
        }
        
        .btn-danger {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }
        
        .table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .table thead th {
            background-color: var(--primary-color);
            color: white;
            border: none;
            font-weight: 600;
        }
        
        .table tbody tr {
            transition: background-color 0.2s ease;
        }
        
        .table tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.05);
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .form-control, .form-select {
            border-radius: 6px;
            border: 1px solid #ddd;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        footer {
            background-color: var(--primary-color);
            color: white;
            padding: 20px 0;
            margin-top: auto;
        }
        
        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .sidebar {
            background: white;
            min-height: calc(100vh - 56px);
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            padding: 20px 0;
        }
        
        .sidebar-item {
            padding: 12px 20px;
            color: #555;
            text-decoration: none;
            display: block;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .sidebar-item:hover {
            background-color: rgba(52, 152, 219, 0.1);
            color: var(--secondary-color);
            border-left-color: var(--secondary-color);
        }
        
        .sidebar-item.active {
            background-color: rgba(52, 152, 219, 0.15);
            color: var(--secondary-color);
            border-left-color: var(--secondary-color);
            font-weight: 600;
        }
        
        .sidebar-item i {
            width: 25px;
            margin-right: 10px;
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            opacity: 0.8;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Loading spinner */
        .spinner-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 200px;
        }
        
        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(0,0,0,0.1);
            border-left-color: var(--secondary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .main-content {
                padding: 15px;
            }
            
            .page-header {
                padding: 15px;
            }
            
            .footer-content {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .stat-card {
                padding: 15px;
            }
            
            .stat-number {
                font-size: 1.5rem;
            }
        }
        
        /* Print styles */
        @media print {
            .no-print {
                display: none !important;
            }
            
            .card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    @auth
        <!-- Navigation Bar -->
        <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: var(--primary-color);">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <i class="fas fa-id-card-alt me-2"></i>Visitors Management System
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-1"></i> Admin Dashboard
                                </a>
                            </li>
                        @elseif(auth()->user()->isReceptionist())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('receptionist.*') ? 'active' : '' }}" href="{{ route('receptionist.dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-1"></i> Reception Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('visitor.checkin') ? 'active' : '' }}" href="">
                                    <i class="fas fa-user-plus me-1"></i> Check-in Visitor
                                </a>
                            </li>
                        @elseif(auth()->user()->isOfficeHolder())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('office-holder.*') ? 'active' : '' }}" href="{{ route('office-holder.dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-1"></i> My Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('office-holder.visitors') ? 'active' : '' }}" href="{{ route('office-holder.visitors') }}">
                                    <i class="fas fa-users me-1"></i> My Visitors
                                </a>
                            </li>
                        @endif
                        
                        <li class="nav-item">
                            @php
                                $user = auth()->user();
                                if ($user->isAdmin()) {
                                    $reportsRoute = route('admin.reports.index');
                                    $isActive = request()->routeIs('admin.reports.*');
                                } elseif ($user->isReceptionist()) {
                                    $reportsRoute = route('receptionist.reports.index');
                                    $isActive = request()->routeIs('receptionist.reports.*');
                                } elseif ($user->isOfficeHolder()) {
                                    $reportsRoute = route('office-holder.reports.index');
                                    $isActive = request()->routeIs('office-holder.reports.*');
                                } else {
                                    $reportsRoute = route('admin.reports.index');
                                    $isActive = request()->routeIs('admin.reports.*');
                                }
                            @endphp
                            
                            <a class="nav-link {{ $isActive ? 'active' : '' }}" href="{{ $reportsRoute }}">
                                <i class="fas fa-chart-bar me-1"></i> Reports
                            </a>
                        </li>
                    </ul>
                    
                    <!-- User Dropdown -->
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <div class="user-avatar me-2">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <div class="d-none d-md-block">
                                    <strong>{{ auth()->user()->name }}</strong>
                                    <small class="d-block">{{ ucfirst(str_replace('_', ' ', auth()->user()->user_type)) }}</small>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile') }}">
                                        <i class="fas fa-user me-2"></i> Profile
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="">
                                        <i class="fas fa-cog me-2"></i> Settings
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Content Area -->
        <div class="container-fluid">
            <div class="row">
                @if(auth()->user()->isAdmin() || auth()->user()->isReceptionist())
                    <!-- Sidebar for Admin and Receptionist -->
                    <div class="col-md-2 col-lg-2 d-none d-md-block sidebar no-print">
                        <div class="sidebar-sticky">
                            @if(auth()->user()->isAdmin())
                                <h6 class="sidebar-heading px-3 mt-4 mb-1 text-muted text-uppercase">
                                    <small>Administration</small>
                                </h6>
                                <a href="{{ route('admin.users.index') }}" class="sidebar-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                    <i class="fas fa-users"></i> Manage Users
                                </a>
                                <a href="{{ route('admin.settings.index') }}" class="sidebar-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                                    <i class="fas fa-cogs"></i> System Settings
                                </a>
                                <a href="{{ route('admin.logs.index') }}" class="sidebar-item {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                                    <i class="fas fa-history"></i> Activity Logs
                                </a>
                                
                                <h6 class="sidebar-heading px-3 mt-4 mb-1 text-muted text-uppercase">
                                    <small>Visitor Management</small>
                                </h6>
                                <a href="{{ route('admin.visitors.index') }}" class="sidebar-item {{ request()->routeIs('admin.visitors.*') ? 'active' : '' }}">
                                    <i class="fas fa-list"></i> All Visitors
                                </a>
                                <a href="{{ route('admin.analytics.index') }}" class="sidebar-item {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
                                    <i class="fas fa-chart-pie"></i> Analytics
                                </a>
                                
                            @elseif(auth()->user()->isReceptionist())
                                <h6 class="sidebar-heading px-3 mt-4 mb-1 text-muted text-uppercase">
                                    <small>Quick Actions</small>
                                </h6>
                                <a href="{{ route('receptionist.checkin') }}" class="sidebar-item {{ request()->routeIs('receptionist.checkin') ? 'active' : '' }}">
                                    <i class="fas fa-bolt"></i> Quick Check-in
                                </a>
                                <a href="{{ route('receptionist.current-visitors') }}" class="sidebar-item {{ request()->routeIs('receptionist.current-visitors') ? 'active' : '' }}">
                                    <i class="fas fa-clock"></i> Current Visitors
                                </a>
                                <a href="{{ route('receptionist.today-visitors') }}" class="sidebar-item {{ request()->routeIs('receptionist.today-visitors') ? 'active' : '' }}">
                                    <i class="fas fa-calendar-day"></i> Today's Visitors
                                </a>
                                
                                <h6 class="sidebar-heading px-3 mt-4 mb-1 text-muted text-uppercase">
                                    <small>Management</small>
                                </h6>
                                <a href="{{ route('receptionist.visitor-history') }}" class="sidebar-item {{ request()->routeIs('receptionist.visitor-history') ? 'active' : '' }}">
                                    <i class="fas fa-history"></i> Visitor History
                                </a>
                                <a href="{{ route('receptionist.tags.index') }}" class="sidebar-item {{ request()->routeIs('receptionist.tags.*') ? 'active' : '' }}">
                                    <i class="fas fa-tags"></i> Manage Tags
                                </a>
                                <a href="{{ route('receptionist.reports.index') }}" class="sidebar-item  {{ request()->routeIs('receptionist.reports.*') ? 'active' : '' }}">
                                    <i class="fas fa-file-alt"></i> Generate Reports
                                </a>
                            @endif
                            
                            <h6 class="sidebar-heading px-3 mt-4 mb-1 text-muted text-uppercase">
                                <small>Quick Stats</small>
                            </h6>
                            <div class="px-3 mb-3">
                                <div class="alert alert-primary py-2 mb-2">
                                    <small class="d-block">Today's Visitors</small>
                                    <strong class="d-block">@php
                                        $todayCount = \App\Models\Visitor::whereDate('created_at', today())->count();
                                        echo $todayCount;
                                    @endphp</strong>
                                </div>
                                @if(auth()->user()->isReceptionist())
                                <div class="alert alert-warning py-2 mb-2">
                                    <small class="d-block">Currently Waiting</small>
                                    <strong class="d-block">@php
                                        $waitingCount = \App\Models\Visitor::where('status', 'waiting')->count();
                                        echo $waitingCount;
                                    @endphp</strong>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Main Content -->
                    <div class="col-md-10 col-lg-10 main-content">
                @else
                    <!-- Full width for Office Holders -->
                    <div class="col-12 main-content">
                @endif
                
                        <!-- Page Header -->
                        <div class="page-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h1 class="mb-0">@yield('page-title', 'Dashboard')</h1>
                                    <p class="text-muted mb-0">@yield('page-description', 'Visitor Management System')</p>
                                </div>
                                <div>
                                    @yield('header-actions')
                                </div>
                            </div>
                        </div>
                        
                        <!-- Flash Messages -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        @if(session('warning'))
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i> {{ session('warning') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        <!-- Main Content -->
                        <main>
                            @yield('content')
                        </main>
                    </div>
            </div>
        </div>
    @else
        <!-- Guest Layout (without sidebar/navbar) -->
        <main>
            @yield('content')
        </main>
    @endauth
    
    <!-- Footer -->
    <footer class="no-print">
        <div class="container">
            <div class="footer-content">
                <div>
                    <strong>Visitor Management System</strong> &copy; {{ date('Y') }}. All rights reserved.
                </div>
                <div>
                    <small>v1.0.0 • Powered by DICT</small>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Auto-dismiss alerts after 5 seconds
        $(document).ready(function() {
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Tooltip initialization
            $('[data-bs-toggle="tooltip"]').tooltip();
            
            // Confirm delete actions
            $('.confirm-delete').on('click', function(e) {
                if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
            
            // Print functionality
            $('.print-btn').on('click', function() {
                window.print();
            });
        });
        
        // Real-time visitor counter (example)
        function updateVisitorCounter() {
            $.ajax({
                url: '/api/current-visitors-count',
                method: 'GET',
                success: function(data) {
                    $('#current-visitors-count').text(data.count);
                }
            });
        }
        
        // Update every 30 seconds if on dashboard
        if (window.location.pathname === '/dashboard') {
            setInterval(updateVisitorCounter, 30000);
        }
    </script>
    
    @stack('scripts')
</body>
</html>