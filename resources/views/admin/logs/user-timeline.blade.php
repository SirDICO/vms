@extends('layouts.app')

@section('title', $user->name . ' - Activity Timeline')

@section('page-title', $user->name . ' - Activity Timeline')
@section('page-description', 'User activity history and audit trail')

@section('header-actions')
    <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-primary">
        <i class="fas fa-user me-2"></i> View Profile
    </a>
    <a href="{{ route('admin.logs.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i> Back to Logs
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-3">
        <!-- User Profile Card -->
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    <div class="user-avatar-lg mx-auto mb-3">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <h5>{{ $user->name }}</h5>
                    <p class="text-muted">{{ $user->email }}</p>
                    <span class="badge bg-primary">{{ ucfirst($user->user_type) }}</span>
                </div>
                
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Staff ID</span>
                        <strong>{{ $user->staff_id }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Department</span>
                        <strong>{{ $user->department ?? 'N/A' }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Status</span>
                        @if($user->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- User Statistics -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Activity Statistics</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Total Activities</span>
                        <strong>{{ $userStats['total_activities'] }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Last Activity</span>
                        <small>
                            @if($userStats['last_activity'])
                                {{ $userStats['last_activity']->created_at->diffForHumans() }}
                            @else
                                Never
                            @endif
                        </small>
                    </div>
                </div>
                
                @if($userStats['top_actions']->count() > 0)
                <div class="mt-3">
                    <h6>Most Common Actions:</h6>
                    <div class="list-group list-group-flush">
                        @foreach($userStats['top_actions'] as $action)
                        <div class="list-group-item d-flex justify-content-between py-1">
                            <small>{{ ucfirst($action->description) }}</small>
                            <span class="badge bg-info">{{ $action->count }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <!-- Activity Timeline -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Activity Timeline</h5>
            </div>
            <div class="card-body">
                @if($activities->count() > 0)
                <div class="timeline">
                    @foreach($activities as $activity)
                    <div class="timeline-item">
                        <div class="timeline-time">
                            {{ $activity->created_at->format('M d, Y') }}
                            <br>
                            <small>{{ $activity->created_at->format('h:i A') }}</small>
                            <br>
                            <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="timeline-content">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">
                                        <span class="badge bg-info">{{ ucfirst($activity->description) }}</span>
                                    </h6>
                                    @if($activity->subject)
                                    <p class="mb-1">
                                        <small>
                                            <strong>Subject:</strong> 
                                            {{ class_basename($activity->subject_type) }}
                                            @if($activity->subject_id)
                                                #{{ $activity->subject_id }}
                                            @endif
                                        </small>
                                    </p>
                                    @endif
                                </div>
                                <a href="{{ route('admin.logs.show', $activity->id) }}" 
                                   class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                            
                            @if($activity->properties && count($activity->properties) > 0)
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-secondary" type="button" 
                                        data-bs-toggle="collapse" data-bs-target="#properties{{ $activity->id }}">
                                    <i class="fas fa-chevron-down me-1"></i> View Properties
                                </button>
                                <div class="collapse mt-2" id="properties{{ $activity->id }}">
                                    <div class="card card-body bg-light p-2">
                                        <table class="table table-sm mb-0">
                                            <tbody>
                                                @foreach($activity->properties as $key => $value)
                                                <tr>
                                                    <td class="border-0" style="width: 30%;">
                                                        <small><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}</strong></small>
                                                    </td>
                                                    <td class="border-0">
                                                        <small>
                                                            @if(is_array($value) || is_object($value))
                                                                {{ json_encode($value) }}
                                                            @else
                                                                {{ $value }}
                                                            @endif
                                                        </small>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            @if($activity->getExtraProperty('ip'))
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-globe me-1"></i>
                                    IP: {{ $activity->getExtraProperty('ip') }}
                                </small>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $activities->links() }}
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-user-clock fa-4x text-muted mb-3"></i>
                    <h4>No Activity Found</h4>
                    <p class="text-muted">{{ $user->name }} has no recorded activities.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background-color: #e9ecef;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 20px;
        padding-left: 20px;
    }
    
    .timeline-item::before {
        content: '';
        position: absolute;
        left: -6px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: #3498db;
        border: 2px solid white;
        z-index: 1;
    }
    
    .timeline-time {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 5px;
    }
    
    .timeline-content {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 15px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .user-avatar-lg {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 2rem;
    }
</style>
@endsection