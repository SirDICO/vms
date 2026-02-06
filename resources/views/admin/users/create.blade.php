@extends('layouts.app')

@section('title', 'New Registration - Visitor Management System')
@section('page-title', 'Add New Users')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-12 col-xl-11 col-xxl-10">
            <!-- Registration Card -->
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    <div class="row">
                        <!-- Left Column - System Information (Narrower) -->
                        <div class="col-lg-4 col-xl-3 pe-lg-4 border-end">
                            <!-- Logo and System Name -->
                            <div class="text-center mb-4">
                                <div class="mb-3">
                                    <i class="fas fa-id-card-alt fa-3x" style="color: #2c3e50;"></i>
                                </div>
                                <h1 class="h4" style="color: #2c3e50;">Headquaters</h1>
                                <h2 class="h5 font-weight-bold" style="color: red;">Nigerian Defence Academy</h2>
                                <h3 class="h6 font-weight-bold" style="color: green;">Visitor Management System</h3>
                                <p class="text-muted small mt-3">New User Registration Portal</p>
                            </div>
                            
                            <!-- Quick Stats -->
                            <div class="mb-4">
                                <h6 class="mb-3 fw-bold">System Status</h6>
                                <div class="mb-3">
                                    <div class="p-3 border rounded bg-light">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-user-check fa-lg text-success me-3"></i>
                                            <div>
                                                <h6 class="mb-0">Active Users</h6>
                                                <small class="text-muted">{{ \App\Models\User::where('is_active', true)->count() }} registered</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="p-3 border rounded bg-light">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-shield-alt fa-lg text-primary me-3"></i>
                                            <div>
                                                <h6 class="mb-0">Secure System</h6>
                                                <small class="text-muted">Military-grade encryption</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="p-3 border rounded bg-light">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-clock fa-lg text-warning me-3"></i>
                                            <div>
                                                <h6 class="mb-0">24/7 Support</h6>
                                                <small class="text-muted">DICT Technical Support</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- User Types -->
                            <div class="pt-3 border-top">
                                <h6 class="mb-3 fw-bold">Available Roles:</h6>
                                <div class="mb-2">
                                    <small class="d-block">
                                        <i class="fas fa-user-tie text-primary me-2"></i>
                                        <strong>Office Holder</strong>
                                    </small>
                                    <small class="text-muted ms-4">Manage visitor meetings</small>
                                </div>
                                <div class="mb-2">
                                    <small class="d-block">
                                        <i class="fas fa-desktop text-success me-2"></i>
                                        <strong>Receptionist</strong>
                                    </small>
                                    <small class="text-muted ms-4">Front desk operations</small>
                                </div>
                                @if(app()->environment('local') || (Auth::check() && Auth::user()->isAdmin()))
                                <div class="mb-2">
                                    <small class="d-block">
                                        <i class="fas fa-user-shield text-danger me-2"></i>
                                        <strong>Administrator</strong>
                                    </small>
                                    <small class="text-muted ms-4">Full system control</small>
                                </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Right Column - Registration Form (Wider) -->
                        <div class="col-lg-8 col-xl-9 ps-lg-4">
                            <!-- Header -->
                            <div class="text-center mb-4">
                                <h2 class="fw-bold mb-1" style="color: #2c3e50;">Create New User Account</h2>
                                <p class="text-muted mb-3">Register a new staff member for the Visitor Management System</p>
                            </div>
                            
                            <!-- Registration Form -->
                            <form method="POST" action="{{ route('admin.users.store') }}" id="registrationForm">
                                @csrf
                                
                                <!-- Personal Information Section -->
                                <div class="card mb-4 border-0 shadow-sm">
                                    <div class="card-header bg-light border-0">
                                        <h5 class="mb-0">
                                            <i class="fas fa-user-circle me-2 text-primary"></i>
                                            Personal Information
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="name" class="form-label fw-semibold">
                                                    <i class="fas fa-user me-1"></i>Full Name *
                                                </label>
                                                <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                                       id="name" name="name" value="{{ old('name') }}" required
                                                       placeholder="Enter your full name">
                                                @error('name')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="staff_id" class="form-label fw-semibold">
                                                    <i class="fas fa-id-card me-1"></i>Staff ID *
                                                </label>
                                                <input type="text" class="form-control form-control-lg @error('staff_id') is-invalid @enderror" 
                                                       id="staff_id" name="staff_id" value="{{ old('staff_id') }}" required
                                                       placeholder="Enter official staff ID">
                                                @error('staff_id')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="email" class="form-label fw-semibold">
                                                    <i class="fas fa-envelope me-1"></i>Email Address *
                                                </label>
                                                <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                                       id="email" name="email" value="{{ old('email') }}" required
                                                       placeholder="name@example.com">
                                                @error('email')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="phone" class="form-label fw-semibold">
                                                    <i class="fas fa-phone me-1"></i>Phone Number
                                                </label>
                                                <input type="tel" class="form-control form-control-lg" 
                                                       id="phone" name="phone" value="{{ old('phone') }}"
                                                       placeholder="+234 800 000 0000">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Account Security Section -->
                                <div class="card mb-4 border-0 shadow-sm">
                                    <div class="card-header bg-light border-0">
                                        <h5 class="mb-0">
                                            <i class="fas fa-lock me-2 text-success"></i>
                                            Account Security
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="password" class="form-label fw-semibold">
                                                    <i class="fas fa-key me-1"></i>Password *
                                                </label>
                                                <div class="input-group input-group-lg">
                                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                                           id="password" name="password" required minlength="4"
                                                           placeholder="Create secure password (min. 4 characters)">
                                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                                <div class="password-strength mt-2">
                                                    <small id="password-strength-text" class="text-muted"></small>
                                                    <div class="progress" style="height: 6px;">
                                                        <div id="password-strength-bar" class="progress-bar" role="progressbar" style="width: 0%"></div>
                                                    </div>
                                                </div>
                                                <small class="form-text text-muted">
                                                    Must be at least 4 characters with uppercase, lowercase, number, and special character
                                                </small>
                                                @error('password')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="password_confirmation" class="form-label fw-semibold">
                                                    <i class="fas fa-key me-1"></i>Confirm Password *
                                                </label>
                                                <div class="input-group input-group-lg">
                                                    <input type="password" class="form-control" 
                                                           id="password_confirmation" name="password_confirmation" required
                                                           placeholder="Re-enter your password">
                                                    <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Professional Information Section -->
                                <div class="card mb-4 border-0 shadow-sm">
                                    <div class="card-header bg-light border-0">
                                        <h5 class="mb-0">
                                            <i class="fas fa-briefcase me-2 text-warning"></i>
                                            Professional Information
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="user_type" class="form-label fw-semibold">
                                                    <i class="fas fa-user-tag me-1"></i>User Role *
                                                </label>
                                                <select class="form-select form-select-lg @error('user_type') is-invalid @enderror" 
                                                        id="user_type" name="user_type" required>
                                                    <option value="">Select your role</option>
                                                    <option value="office_holder" {{ old('user_type') == 'office_holder' ? 'selected' : '' }}>Office Holder</option>
                                                    <option value="receptionist" {{ old('user_type') == 'receptionist' ? 'selected' : '' }}>Receptionist</option>
                                                    @if(app()->environment('local') || (Auth::check() && Auth::user()->isAdmin()))
                                                    <option value="admin" {{ old('user_type') == 'admin' ? 'selected' : '' }}>Administrator</option>
                                                    @endif
                                                </select>
                                                @error('user_type')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="department" class="form-label fw-semibold">
                                                    <i class="fas fa-building me-1"></i>Department
                                                </label>
                                                <input type="text" class="form-control form-control-lg" 
                                                       id="department" name="department" value="{{ old('department') }}"
                                                       placeholder="e.g., ICT Department, Administration">
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="rank" class="form-label fw-semibold">
                                                    <i class="fas fa-award me-1"></i>Rank/Title
                                                </label>
                                                <input type="text" class="form-control form-control-lg" 
                                                       id="rank" name="rank" value="{{ old('rank') }}"
                                                       placeholder="e.g., Major, Director, Manager">
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="appointment" class="form-label fw-semibold">
                                                    <i class="fas fa-briefcase me-1"></i>Appointment
                                                </label>
                                                <input type="text" class="form-control form-control-lg" 
                                                       id="appointment" name="appointment" value="{{ old('appointment') }}"
                                                       placeholder="e.g., Head of Department, Manager">
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="office_phone_number" class="form-label fw-semibold">
                                                    <i class="fas fa-phone-office me-1"></i>Office Phone Number
                                                </label>
                                                <input type="tel" class="form-control form-control-lg" 
                                                       id="office_phone_number" name="office_phone_number" value="{{ old('office_phone_number') }}"
                                                       placeholder="Office extension number">
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">
                                                    <i class="fas fa-toggle-on me-1"></i>Account Status
                                                </label>
                                                <div class="form-check form-switch mt-2">
                                                    <input type="hidden" name="is_active" value="0">
                                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }} style="width: 3em; height: 1.5em;">
                                                    <label class="form-check-label ms-2 fw-semibold" for="is_active">
                                                        Activate account immediately
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Form Actions -->
                                <div class="row mt-4">
                                    <div class="col-md-8">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="terms_agreement" name="terms_agreement" required>
                                            <label class="form-check-label small" for="terms_agreement">
                                                I agree to the <a href="#" class="text-decoration-none">Terms of Service</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>. I confirm that all information provided is accurate.
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary btn-lg py-3">
                                                <i class="fas fa-user-plus me-2"></i>Complete Registration
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Additional Links -->
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="text-center">
                                            @if(!Auth::check())
                                            <p class="mb-0 small">
                                                <a href="{{ route('password.request') }}" class="text-decoration-none">
                                                    <i class="fas fa-question-circle me-1"></i>Forgot Password? Need Help?
                                                </a>
                                            </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Registration JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('password');
        
        if (togglePassword && passwordField) {
            togglePassword.addEventListener('click', function() {
                const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordField.setAttribute('type', type);
                const icon = this.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                }
            });
        }
        
        // Toggle confirm password visibility
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPasswordField = document.getElementById('password_confirmation');
        
        if (toggleConfirmPassword && confirmPasswordField) {
            toggleConfirmPassword.addEventListener('click', function() {
                const type = confirmPasswordField.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPasswordField.setAttribute('type', type);
                const icon = this.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                }
            });
        }
        
        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('password-strength-bar');
        const strengthText = document.getElementById('password-strength-text');
        
        if (passwordInput && strengthBar && strengthText) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                let messages = [];
                
                // Length check (up to 25%) - Minimum 4 characters
                if (password.length >= 4) {
                    // Scale from 0 to 25% based on length (max at 12+ characters)
                    const lengthScore = Math.min(25, (password.length - 4) * 3 + 5);
                    strength += lengthScore;
                } else {
                    messages.push('At least 4 characters');
                }
                
                // Uppercase check (20%)
                if (/[A-Z]/.test(password)) {
                    strength += 20;
                } else {
                    messages.push('One uppercase letter');
                }
                
                // Lowercase check (20%)
                if (/[a-z]/.test(password)) {
                    strength += 20;
                } else {
                    messages.push('One lowercase letter');
                }
                
                // Number check (15%)
                if (/[0-9]/.test(password)) {
                    strength += 15;
                } else {
                    messages.push('One number');
                }
                
                // Special character check (20%)
                if (/[^A-Za-z0-9]/.test(password)) {
                    strength += 20;
                } else {
                    messages.push('One special character');
                }
                
                // Cap at 100%
                strength = Math.min(strength, 100);
                
                // Update progress bar
                strengthBar.style.width = strength + '%';
                
                // Update color and text based on new scoring
                if (strength < 30) {
                    strengthBar.className = 'progress-bar bg-danger';
                    strengthText.textContent = 'Very Weak';
                    strengthText.className = 'text-danger';
                } else if (strength < 50) {
                    strengthBar.className = 'progress-bar bg-warning';
                    strengthText.textContent = 'Weak';
                    strengthText.className = 'text-warning';
                } else if (strength < 70) {
                    strengthBar.className = 'progress-bar bg-info';
                    strengthText.textContent = 'Fair';
                    strengthText.className = 'text-info';
                } else if (strength < 85) {
                    strengthBar.className = 'progress-bar bg-primary';
                    strengthText.textContent = 'Good';
                    strengthText.className = 'text-primary';
                } else {
                    strengthBar.className = 'progress-bar bg-success';
                    strengthText.textContent = 'Very Strong';
                    strengthText.className = 'text-success';
                }
                
                // Show requirements not met
                if (messages.length > 0 && password.length > 0) {
                    strengthText.textContent += ' - Missing: ' + messages.join(', ');
                }
            });
        }
        
        // Form validation and submission - SIMPLIFIED to avoid CSRF issues
        const form = document.getElementById('registrationForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                // Check passwords match
                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('password_confirmation').value;
                
                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match. Please check and try again.');
                    document.getElementById('password_confirmation').focus();
                    return false;
                }
                
                // Check password meets minimum requirements
                if (password.length < 4) {
                    e.preventDefault();
                    alert('Password must be at least 4 characters long.');
                    document.getElementById('password').focus();
                    return false;
                }
                
                // Check terms agreement
                const termsAgreed = document.getElementById('terms_agreement').checked;
                if (!termsAgreed) {
                    e.preventDefault();
                    alert('You must agree to the Terms of Service and Privacy Policy to continue.');
                    return false;
                }
                
                // Show loading state - Keep it simple
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing Registration...';
                    submitBtn.disabled = true;
                }
                
                // Allow form to submit normally
                return true;
            });
        }
        
        // Auto-focus on first field
        const nameField = document.getElementById('name');
        if (nameField) {
            nameField.focus();
        }
    });
</script>

<style>
    /* Full page background */
    body, html {
        margin: 0;
        padding: 0;
        height: 100%;
        background: linear-gradient(135deg, #06964c 0%, #961c06 100%);
        background-attachment: fixed;
    }
    
    .min-vh-100 {
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 20px 0;
    }
    
    /* Card Styling */
    .card {
        border-radius: 20px;
        border: none;
        margin: 0 auto;
    }
    
    .card-header {
        background-color: #f8f9fa !important;
        border-radius: 15px 15px 0 0 !important;
        padding: 1.25rem 1.5rem !important;
    }
    
    .card-body {
        padding: 1.5rem !important;
    }
    
    /* Form Controls */
    .form-control-lg {
        padding: 0.75rem 1rem;
        font-size: 1rem;
        border-radius: 10px;
        border: 1px solid #dee2e6;
        transition: all 0.3s ease;
    }
    
    .form-control-lg:focus {
        border-color: #2c3e50;
        box-shadow: 0 0 0 0.25rem rgba(44, 62, 80, 0.25);
        transform: translateY(-1px);
    }
    
    .form-select-lg {
        padding: 0.75rem 1rem;
        font-size: 1rem;
        border-radius: 10px;
        background-position: right 1rem center;
    }
    
    /* Input Group */
    .input-group-lg {
        border-radius: 10px;
    }
    
    .input-group-lg .form-control {
        border-radius: 10px 0 0 10px;
    }
    
    .input-group-lg .btn {
        border-radius: 0 10px 10px 0;
        background-color: #f8f9fa;
    }
    
    /* Button Styling */
    .btn-primary {
        background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        border: none;
        border-radius: 12px;
        padding: 0.875rem 2rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(44, 62, 80, 0.2);
    }
    
    /* Section Styling */
    .form-label {
        font-size: 0.95rem;
        margin-bottom: 0.5rem;
        color: #2c3e50;
    }
    
    .form-text {
        font-size: 0.85rem;
    }
    
    /* Password Strength Indicator */
    .password-strength .progress {
        height: 6px !important;
        border-radius: 10px;
        margin-top: 5px;
    }
    
    .password-strength .progress-bar {
        border-radius: 10px;
        transition: width 0.5s ease;
    }
    
    /* Responsive Design */
    @media (max-width: 992px) {
        .border-end {
            border-right: none !important;
            border-bottom: 1px solid #dee2e6 !important;
            padding-bottom: 2rem;
            margin-bottom: 2rem;
        }
        
        .pe-lg-4, .ps-lg-4 {
            padding-left: 1.5rem !important;
            padding-right: 1.5rem !important;
        }
        
        .card-body {
            padding: 1rem !important;
        }
    }
    
    @media (max-width: 768px) {
        .col-md-6 {
            margin-bottom: 1rem;
        }
        
        .btn-lg {
            padding: 0.75rem 1.5rem;
        }
    }
    
    /* Form Switch */
    .form-check-input:checked {
        background-color: #27ae60;
        border-color: #27ae60;
    }
    
    .form-switch .form-check-input {
        width: 3em;
        height: 1.5em;
        cursor: pointer;
    }
    
    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .card {
        animation: fadeInUp 0.6s ease-out;
    }
    
    /* Custom Column Widths */
    .col-lg-4 {
        max-width: 320px;
    }
    
    .col-lg-8 {
        max-width: calc(100% - 320px);
    }
    
    /* Grid Spacing */
    .row.g-3 > [class*="col-"] {
        padding-right: calc(var(--bs-gutter-x) * 1);
        padding-left: calc(var(--bs-gutter-x) * 1);
    }
</style>
@endsection