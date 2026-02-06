<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Visitor Management System')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
        }
        
        .guest-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .guest-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .guest-sidebar {
            background: linear-gradient(135deg, var(--primary-color) 0%, #1a2530 100%);
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .guest-content {
            padding: 40px;
        }
        
        .system-logo {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .system-tagline {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
        }
        
        .feature-list {
            margin-top: 30px;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .feature-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        
        @media (max-width: 768px) {
            .guest-sidebar {
                padding: 30px;
            }
            
            .guest-content {
                padding: 30px;
            }
            
            body {
                padding: 10px;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="container-fluid guest-container">
        <div class="row g-0 guest-card">
            <!-- Left Sidebar with System Info -->
            <div class="col-lg-5 d-none d-lg-block guest-sidebar">
                <div class="system-logo">
                    <i class="fas fa-id-card-alt me-2"></i>VMS
                </div>
                <h1 class="display-6 mb-4">Visitor Management System</h1>
                <p class="system-tagline">
                    Streamline your visitor management process with our secure, efficient, and user-friendly system. 
                    Manage check-ins, appointments, and security protocols all in one place.
                </p>
                
                <div class="feature-list">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Secure Access Control</h6>
                            <small>Role-based authentication and authorization</small>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Real-time Monitoring</h6>
                            <small>Live tracking of visitor movements</small>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Instant Notifications</h6>
                            <small>Automatic alerts for appointments</small>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Comprehensive Reports</h6>
                            <small>Detailed analytics and insights</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Content Area -->
            <div class="col-lg-7 guest-content">
                <!-- Back to Home Button -->
                <div class="mb-4">
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to Home
                    </a>
                </div>
                
                <!-- Page Content -->
                @yield('content')
                
                <!-- Footer Links -->
                <div class="mt-5 pt-4 border-top">
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Need help? Contact system administrator
                            </small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small class="text-muted">
                                &copy; {{ date('Y') }} VMS v1.0.0
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    
    @stack('scripts')
</body>
</html>