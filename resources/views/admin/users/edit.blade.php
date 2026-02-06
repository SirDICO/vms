@extends('layouts.app')

@section('title', 'Edit User - Admin Dashboard')

@section('page-title', 'Edit User: ' . $user->name)
@section('page-description', 'Update user information')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit User Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="staff_id" class="form-label">Staff ID *</label>
                            <input type="text" class="form-control @error('staff_id') is-invalid @enderror" 
                                   id="staff_id" name="staff_id" value="{{ old('staff_id', $user->staff_id) }}" required>
                            @error('staff_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="user_type" class="form-label">User Role *</label>
                            <select class="form-select @error('user_type') is-invalid @enderror" 
                                    id="user_type" name="user_type" required>
                                <option value="">Select Role</option>
                                <option value="office_holder" {{ old('user_type', $user->user_type) == 'office_holder' ? 'selected' : '' }}>
                                    Office Holder
                                </option>
                                <option value="receptionist" {{ old('user_type', $user->user_type) == 'receptionist' ? 'selected' : '' }}>
                                    Receptionist
                                </option>
                                <option value="admin" {{ old('user_type', $user->user_type) == 'admin' ? 'selected' : '' }}>
                                    Administrator
                                </option>
                            </select>
                            @error('user_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Department</label>
                            <input type="text" class="form-control" 
                                   id="department" name="department" value="{{ old('department', $user->department) }}">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" 
                                   id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="office_phone_number" class="form-label">Office Phone</label>
                            <input type="tel" class="form-control" 
                                   id="office_phone_number" name="office_phone_number" value="{{ old('office_phone_number', $user->office_phone_number) }}">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="rank" class="form-label">Rank/Title</label>
                            <input type="text" class="form-control" 
                                   id="rank" name="rank" value="{{ old('rank', $user->rank) }}">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="appointment" class="form-label">Appointment</label>
                            <input type="text" class="form-control" 
                                   id="appointment" name="appointment" value="{{ old('appointment', $user->appointment) }}">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                   {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Account is active
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Users
                        </a>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-outline-info">
                                <i class="fas fa-eye me-2"></i> View
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Update User
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Reset Password Card -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Reset Password</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Reset the user's password. They will need to use the new password to login.</p>
                <a href="{{ route('admin.users.reset-password', $user->id) }}" class="btn btn-warning">
                    <i class="fas fa-key me-2"></i> Reset Password
                </a>
            </div>
        </div>
        
        <!-- Danger Zone -->
        <div class="card mt-4 border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Danger Zone</h5>
            </div>
            <div class="card-body">
                @if($user->trashed())
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        This user account is currently deleted.
                    </div>
                    <div class="d-flex gap-2">
                        <form method="POST" action="{{ route('admin.users.restore', $user->id) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-trash-restore me-2"></i> Restore Account
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.users.force', $user->id) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('Permanently delete this user? This cannot be undone!')">
                                <i class="fas fa-trash-alt me-2"></i> Permanently Delete
                            </button>
                        </form>
                    </div>
                @else
                    @if($user->id != Auth::id())
                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('Delete this user? This will deactivate their account.')">
                                <i class="fas fa-trash me-2"></i> Delete User
                            </button>
                        </form>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            You cannot delete your own account.
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection