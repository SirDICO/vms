@extends('layouts.app')

@section('title', 'My Profile - VMS')

@section('page-title', 'My Profile')
@section('page-description', 'Manage your account information and preferences')

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- Profile Card -->
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-4">
                    <div class="user-avatar-lg mx-auto mb-3">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <h4>{{ auth()->user()->name }}</h4>
                    <p class="text-muted mb-1">{{ auth()->user()->full_title }}</p>
                    <span class="badge bg-primary">{{ ucfirst(auth()->user()->user_type) }}</span>
                </div>
                
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Staff ID</span>
                        <strong>{{ auth()->user()->staff_id }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Department</span>
                        <strong>{{ auth()->user()->department ?? 'N/A' }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Account Status</span>
                        @if(auth()->user()->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Last Login</span>
                        <span>{{ auth()->user()->last_login_at ? auth()->user()->last_login_at->diffForHumans() : 'Never' }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Logins -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Recent Logins</h5>
            </div>
            <div class="card-body">
                @if($recentLogins->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentLogins as $login)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between">
                                    <small>{{ $login->created_at->format('M d, Y') }}</small>
                                    <small>{{ $login->created_at->format('h:i A') }}</small>
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-globe me-1"></i>
                                    {{ $login->properties['ip'] ?? 'Unknown IP' }}
                                </small>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No recent login activity found.</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <!-- Edit Profile Form -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Profile Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile') }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="staff_id" class="form-label">Staff ID</label>
                            <input type="text" class="form-control" value="{{ auth()->user()->staff_id }}" readonly>
                            <small class="text-muted">Staff ID cannot be changed</small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Department</label>
                            <input type="text" class="form-control" value="{{ auth()->user()->department }}" readonly>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Change Password -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Change Password</h5>
            </div>
            <div class="card-body">
                <form id="changePasswordForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password *</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="new_password" class="form-label">New Password *</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                            <div class="progress mt-2" style="height: 5px;">
                                <div class="progress-bar" id="passwordStrength" role="progressbar" style="width: 0%"></div>
                            </div>
                            <small class="text-muted">Password must be at least 8 characters with uppercase, lowercase, number, and symbol</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="new_password_confirmation" class="form-label">Confirm New Password *</label>
                            <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="button" class="btn btn-warning" onclick="changePassword()">Change Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .user-avatar-lg {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 600;
        margin: 0 auto;
    }
</style>

<script>
    function changePassword() {
        const formData = new FormData(document.getElementById('changePasswordForm'));
        
        fetch('{{ route("profile") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Password changed successfully!');
                document.getElementById('changePasswordForm').reset();
                $('#passwordStrength').css('width', '0%').removeClass().addClass('progress-bar');
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('An error occurred. Please try again.');
        });
    }
    
    // Password strength indicator
    $('#new_password').on('input', function() {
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
</script>
@endsection