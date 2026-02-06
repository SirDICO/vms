@extends('layouts.app')

@section('title', 'Reset Password - Admin Dashboard')

@section('page-title', 'Reset Password: ' . $user->name)
@section('page-description', 'Set a new password for this user')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Reset User Password</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    This will reset the password for <strong>{{ $user->name }}</strong> ({{ $user->email }}).
                    They will need to use the new password to login.
                </div>
                
                <form method="POST" action="{{ route('admin.users.reset-password.update', $user->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password *</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" required>
                        <div class="progress mt-2" style="height: 5px;">
                            <div class="progress-bar" id="passwordStrength" role="progressbar" style="width: 0%"></div>
                        </div>
                        <small class="text-muted">Min 8 chars with uppercase, lowercase, number, and symbol</small>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirm New Password *</label>
                        <input type="password" class="form-control" 
                               id="password_confirmation" name="password_confirmation" required>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to User
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-key me-2"></i> Reset Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Password strength indicator
        $('#password').on('input', function() {
            const password = $(this).val();
            let strength = 0;
            
            if (password.length >= 8) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;
            if (/[^A-Za-z0-9]/.test(password)) strength += 25;
            
            const $bar = $('#passwordStrength');
            $bar.css('width', strength + '%');
            
            if (strength < 50) {
                $bar.removeClass().addClass('progress-bar bg-danger');
            } else if (strength < 75) {
                $bar.removeClass().addClass('progress-bar bg-warning');
            } else {
                $bar.removeClass().addClass('progress-bar bg-success');
            }
        });
        
        // Form submission
        $('form').submit(function(e) {
            const password = $('#password').val();
            const confirmPassword = $('#password_confirmation').val();
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
        });
    });
</script>
@endsection