@extends('layouts.app')

@section('title', $user->name . ' - Admin Dashboard')

@section('page-title', $user->name)
@section('page-description', 'User Details')

@section('header-actions')
    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary">
        <i class="fas fa-edit me-2"></i> Edit User
    </a>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i> Back to Users
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- User Profile Card -->
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-4">
                    <div class="user-avatar mx-auto mb-3">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <h4>{{ $user->name }}</h4>
                    <p class="text-muted mb-1">
                        <span class="text-danger">{{ $user->rank ? $user->rank . ' ' : '' }}</span><br>
                        @if($user->appointment)
                            {{ $user->appointment }}
                        @endif
                    </p>
                    <span class="badge 
                        @if($user->user_type == 'admin') bg-danger
                        @elseif($user->user_type == 'receptionist') bg-success
                        @else bg-primary @endif">
                        {{ ucfirst($user->user_type) }}
                    </span>
                </div>
                
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Staff ID</span>
                        <strong>{{ $user->staff_id }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Email</span>
                        <strong>{{ $user->email }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Phone</span>
                        <strong>{{ $user->phone ?? 'N/A' }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Department</span>
                        <strong>{{ $user->department ?? 'N/A' }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Office Phone</span>
                        <strong>{{ $user->office_phone_number ?? 'N/A' }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Account Status</span>
                        @if($user->trashed())
                            <span class="badge bg-danger">Deleted</span>
                        @elseif(!$user->is_active)
                            <span class="badge bg-warning">Inactive</span>
                        @else
                            <span class="badge bg-success">Active</span>
                        @endif
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Last Login</span>
                        <span>{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Member Since</span>
                        <span>{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.users.reset-password', $user->id) }}" class="btn btn-warning">
                        <i class="fas fa-key me-2"></i> Reset Password
                    </a>
                    
                    @if(!$user->trashed() && $user->id != Auth::id())
                        <form method="POST" action="{{ route('admin.users.toggle-status', $user->id) }}" class="d-grid">
                            @csrf
                            <button type="submit" class="btn btn-{{ $user->is_active ? 'warning' : 'success' }}">
                                <i class="fas fa-power-off me-2"></i>
                                {{ $user->is_active ? 'Deactivate Account' : 'Activate Account' }}
                            </button>
                        </form>
                    @endif
                    
                    @if($user->user_type == 'office_holder')
                        <a href="{{ route('admin.users.visitors', $user->id) }}" class="btn btn-outline-info">
                            <i class="fas fa-users me-2"></i> View Visitors
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <!-- User Statistics -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h6 class="mb-1">Total Visitors</h6>
                        <h3>{{ $user->visitorsToSee->count() }}</h3>
                        <small>Assigned to this user</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h6 class="mb-1">Checked In</h6>
                        <h3>{{ $user->checkedInVisitors->count() }}</h3>
                        <small>By this receptionist</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h6 class="mb-1">Checked Out</h6>
                        <h3>{{ $user->checkedOutVisitors->count() }}</h3>
                        <small>By this receptionist</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Activity</h5>
            </div>
            <div class="card-body">
                @if($recentActivity->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Action</th>
                                <th>Details</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentActivity as $activity)
                            <tr>
                                <td>{{ $activity->created_at->diffForHumans() }}</td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($activity->description) }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        @if($activity->properties)
                                            {{ json_encode($activity->properties) }}
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <small>{{ $activity->properties['ip'] ?? 'N/A' }}</small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No recent activity found for this user.</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Visitor History (for office holders) -->
        @if($user->user_type == 'office_holder' && $user->visitorsToSee->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Recent Visitors</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Visitor</th>
                                <th>Check-in Time</th>
                                <th>Status</th>
                                <th>Purpose</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->visitorsToSee->take(5) as $visitor)
                            <tr>
                                <td>{{ $visitor->full_name ?? $visitor->first_name . ' ' . $visitor->last_name }}</td>
                                <td>{{ $visitor->check_in_time ? $visitor->check_in_time->format('M d, H:i') : 'N/A' }}</td>
                                <td>
                                    <span class="badge 
                                        @if($visitor->status == 'checked_out') bg-success
                                        @elseif($visitor->status == 'waiting') bg-warning
                                        @elseif($visitor->status == 'in_meeting') bg-info
                                        @else bg-secondary @endif">
                                        {{ ucfirst($visitor->status) }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($visitor->purpose, 30) }}</td>
                                <td>
                                    <a href="{{ route('admin.users.visitors', $user->id) }}" class="btn btn-sm btn-outline-primary">
                                        View All
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('admin.users.visitors', $user->id) }}" class="btn btn-primary">
                        <i class="fas fa-users me-2"></i> View All Visitors
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('styles')
<style>
    .user-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        font-weight: bold;
        margin: 0 auto;
    }
    
    .list-group-item {
        border: none;
        padding: 0.75rem 0;
    }
    
    .list-group-item span:first-child {
        color: #6c757d;
    }
</style>
@endsection