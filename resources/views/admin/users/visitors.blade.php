@extends('layouts.app')

@section('title', 'Visitors for ' . $user->name . ' - Admin Dashboard')

@section('page-title', 'Visitors for ' . $user->name)
@section('page-description', 'View all visitors assigned to this office holder')

@section('header-actions')
    <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i> Back to User
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Visitor Management</h5>
            
            <!-- Quick Stats -->
            <div class="d-flex gap-3">
                <div class="text-center">
                    <small class="text-muted d-block">Total Visitors</small>
                    <h4 class="mb-0">{{ $user->visitorsToSee()->count() }}</h4>
                </div>
                <div class="text-center">
                    <small class="text-muted d-block">Active Today</small>
                    <h4 class="mb-0">{{ $user->visitorsToSee()->whereDate('check_in_time', today())->count() }}</h4>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-body">
        <!-- Filter Form -->
        <div class="row mb-4">
            <div class="col-md-12">
                <form method="GET" action="{{ route('admin.users.visitors', $user->id) }}" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by name, email, phone..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="waiting" {{ request('status') == 'waiting' ? 'selected' : '' }}>Waiting</option>
                            <option value="in_meeting" {{ request('status') == 'in_meeting' ? 'selected' : '' }}>In Meeting</option>
                            <option value="checked_out" {{ request('status') == 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="date" class="form-control" 
                               value="{{ request('date') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Visitors Table -->
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Contact Info</th>
                        <th>Check-in Time</th>
                        <th>Check-out Time</th>
                        <th>Status</th>
                        <th>Purpose</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visitors as $visitor)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-3">
                                    <div class="avatar-title bg-primary rounded-circle">
                                        {{ substr($visitor->first_name ?? '', 0, 1) }}{{ substr($visitor->last_name ?? '', 0, 1) }}
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $visitor->first_name ?? '' }} {{ $visitor->last_name ?? '' }}</h6>
                                    <small class="text-muted">ID: {{ $visitor->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <small class="d-block">{{ $visitor->email ?? 'N/A' }}</small>
                            <small class="text-muted">{{ $visitor->phone ?? 'N/A' }}</small>
                        </td>
                        <td>
                            @if($visitor->check_in_time)
                                <div>{{ $visitor->check_in_time->format('M d, Y') }}</div>
                                <small class="text-muted">{{ $visitor->check_in_time->format('h:i A') }}</small>
                            @else
                                <span class="text-muted">Not checked in</span>
                            @endif
                        </td>
                        <td>
                            @if($visitor->check_out_time)
                                <div>{{ $visitor->check_out_time->format('M d, Y') }}</div>
                                <small class="text-muted">{{ $visitor->check_out_time->format('h:i A') }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $statusColors = [
                                    'waiting' => 'warning',
                                    'in_meeting' => 'info',
                                    'checked_out' => 'success',
                                    'cancelled' => 'danger'
                                ];
                                $color = $statusColors[$visitor->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }}">
                                {{ ucfirst(str_replace('_', ' ', $visitor->status)) }}
                            </span>
                        </td>
                        <td>
                            <small>{{ Str::limit($visitor->purpose, 40) }}</small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.visitors.show', $visitor->id) }}" class="btn btn-outline-info" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="text-muted">
                                <i class="fas fa-users fa-3x mb-3"></i>
                                <h5>No visitors found</h5>
                                <p>No visitors have been assigned to this office holder yet.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($visitors->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Showing {{ $visitors->firstItem() }} to {{ $visitors->lastItem() }} of {{ $visitors->total() }} visitors
            </div>
            <div>
                {{ $visitors->withQueryString()->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Visitor Summary Card -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h6 class="mb-1">Waiting</h6>
                <h3>{{ $user->visitorsToSee()->where('status', 'waiting')->count() }}</h3>
                <small>Visitors waiting to meet</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h6 class="mb-1">In Meeting</h6>
                <h3>{{ $user->visitorsToSee()->where('status', 'in_meeting')->count() }}</h3>
                <small>Currently in meeting</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h6 class="mb-1">Completed</h6>
                <h3>{{ $user->visitorsToSee()->where('status', 'checked_out')->count() }}</h3>
                <small>Meetings completed</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h6 class="mb-1">Cancelled</h6>
                <h3>{{ $user->visitorsToSee()->where('status', 'cancelled')->count() }}</h3>
                <small>Cancelled visits</small>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .avatar-sm {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .avatar-title {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        font-size: 14px;
    }
    
    .table tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }
    
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
</style>
@endsection