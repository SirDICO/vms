@extends('layouts.app')

@section('title', 'Login - Visitor Management System')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-11 col-lg-10 col-xl-9">
            <!-- Login Card -->
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    <div class="row">
                        <!-- Left Column - Additional Information -->
                        <div class="col-lg-6 pe-lg-4 border-end">
                            <!-- User Type Information -->
                            <div class="mb-4">
                                <h6 class="mb-3 fw-bold">Access Information</h6>
                                <div class="mb-3">
                                    <div class="p-3 border rounded">
                                        <i class="fas fa-user-shield fa-2x mb-2 text-primary"></i>
                                        <h6 class="mb-1">Administrator</h6>
                                        <small class="text-muted">System configuration & user management</small>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="p-3 border rounded">
                                        <i class="fas fa-desktop fa-2x mb-2 text-success"></i>
                                        <h6 class="mb-1">Receptionist</h6>
                                        <small class="text-muted">Visitor check-in/out & front desk operations</small>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="p-3 border rounded">
                                        <i class="fas fa-user-tie fa-2x mb-2 text-warning"></i>
                                        <h6 class="mb-1">Office Holder</h6>
                                        <small class="text-muted">Visitor meetings & appointment management</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- System Status -->
                            <div class="pt-3 border-top">
                                <div class="mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-server me-1"></i>
                                        System Status: <span class="text-success">● Online</span>
                                    </small>
                                </div>
                                <div>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ now()->format('l, F j, Y \a\t g:i A') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Right Column - Login Form -->
                        <div class="col-lg-6 ps-lg-4">
                            <!-- Logo and System Name -->
                            <div class="text-center mb-4">
                                <div class="mb-3">
                                    <i class="fas fa-id-card-alt fa-3x" style="color: #2c3e50;"></i>
                                </div>
                                <h1 class="h4" style="color: #2c3e50;">Headquaters</h1>
                                <h2 class="h5 font-weight-bold" style="color: red;">Nigerian Defence Academy</h2>
                                <h3 class="h6 font-weight-bold" style="color: green;">Visitor Management System</h3>
                                <p class="text-muted small">Secure access for authorized personnel only</p>
                            </div>
                            
                            <!-- Login Form -->
                            <form method="POST" action="{{ route('login') }}">
                                @csrf
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label small">
                                        <i class="fas fa-envelope me-2"></i>Email Address / Staff ID
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-user"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               id="email" 
                                               name="email" 
                                               value="{{ old('email') }}" 
                                               placeholder="Enter your email or staff ID" 
                                               required 
                                               autocomplete="email" 
                                               autofocus>
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="password" class="form-label small">
                                        <i class="fas fa-lock me-2"></i>Password
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-key"></i>
                                        </span>
                                        <input type="password" 
                                               class="form-control @error('password') is-invalid @enderror" 
                                               id="password" 
                                               name="password" 
                                               placeholder="Enter your password" 
                                               required 
                                               autocomplete="current-password">
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="remember">
                                            Remember me on this device
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="d-grid mb-3">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-sign-in-alt me-2"></i>Sign In
                                    </button>
                                </div>
                                
                                @if (Route::has('password.request'))
                                    <div class="text-center">
                                        <a href="{{ route('password.request') }}" class="text-decoration-none small">
                                            <i class="fas fa-question-circle me-1"></i>Forgot Your Password?
                                        </a>
                                    </div>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Login Page -->
<script>
    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('password');
        
        if (togglePassword && passwordField) {
            togglePassword.addEventListener('click', function() {
                // Toggle the type attribute
                const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordField.setAttribute('type', type);
                
                // Toggle the icon
                const icon = this.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                }
            });
        }
        
        // Auto-focus on email field
        const emailField = document.getElementById('email');
        if (emailField) {
            emailField.focus();
        }
        
        // Form validation
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const email = document.getElementById('email').value.trim();
                const password = document.getElementById('password').value.trim();
                
                if (!email || !password) {
                    e.preventDefault();
                    alert('Please fill in all required fields.');
                    return false;
                }
                
                // Show loading state
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Signing In...';
                    submitBtn.disabled = true;
                }
            });
        }
    });
</script>

<!-- Demo Credentials Modal (Development Only) -->
@if(app()->environment('local'))
<div class="modal fade" id="demoCredentialsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Demo Credentials</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <h6>Administrator</h6>
                    <p class="mb-1">Email: admin@visitorsystem.com</p>
                    <p>Password: admin123</p>
                </div>
                <div class="mb-3">
                    <h6>Receptionist</h6>
                    <p class="mb-1">Email: receptionist@visitorsystem.com</p>
                    <p>Password: receptionist123</p>
                </div>
                <div class="mb-3">
                    <h6>Office Holder</h6>
                    <p class="mb-1">Email: manager@visitorsystem.com</p>
                    <p>Password: manager123</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endif

<style>
    /* Full page background with the provided colors */
    body, html {
        margin: 0;
        padding: 0;
        height: 100%;
    }
    
    .min-vh-100 {
        min-height: 100vh;
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #06964c 0%, #961c06 100%);
        background-size: cover;
        background-attachment: fixed;
        padding: 20px 0;
    }
    
    .container-fluid {
        width: 100%;
        padding-right: 15px;
        padding-left: 15px;
        margin-right: auto;
        margin-left: auto;
    }
    
    .card {
        border-radius: 15px;
        overflow: hidden;
        border: none;
        margin: 0 auto;
    }
    
    .card-body {
        background: white;
    }
    
    .input-group-text {
        background-color: #f8f9fa;
        border-right: none;
    }
    
    .form-control {
        border-left: none;
    }
    
    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(44, 62, 80, 0.25);
        border-color: #2c3e50;
    }
    
    .btn-primary {
        background: linear-gradient(to right, #2c3e50, #3498db);
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(44, 62, 80, 0.3);
    }
    
    .border, .border-end, .border-top {
        border-color: #e9ecef !important;
    }
    
    .text-success {
        color: #27ae60 !important;
    }
    
    /* Responsive design */
    @media (max-width: 991px) {
        .border-end {
            border-right: none !important;
            border-bottom: 1px solid #e9ecef !important;
            padding-bottom: 2rem;
            margin-bottom: 2rem;
        }
        
        .pe-lg-4 {
            padding-right: 1.5rem !important;
        }
        
        .ps-lg-4 {
            padding-left: 1.5rem !important;
        }
    }
    
    /* Animation for login form */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .card {
        animation: fadeInUp 0.6s ease-out;
    }
    
    /* Center the card vertically and horizontally */
    .row.justify-content-center {
        min-height: calc(100vh - 40px);
    }
</style>
@endsection