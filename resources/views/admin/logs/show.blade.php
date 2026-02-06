@extends('layouts.app')

@section('title', 'Activity Log Details - Admin Dashboard')

@section('page-title', 'Activity Log Details')
@section('page-description', 'Detailed view of system activity')

@section('header-actions')
    <a href="{{ route('admin.logs.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i> Back to Logs
    </a>
    <form method="POST" action="{{ route('admin.logs.destroy', $activity->id) }}" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" 
                onclick="return confirm('Delete this activity log?')">
            <i class="fas fa-trash me-2"></i> Delete
        </button>
    </form>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- Activity Details Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Activity Information</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Log ID</span>
                        <strong>#{{ $activity->id }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Timestamp</span>
                        <strong>{{ $activity->created_at->format('Y-m-d H:i:s') }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Time Ago</span>
                        <strong>{{ $activity->created_at->diffForHumans() }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Log Name</span>
                        <strong>{{ $activity->log_name ?? 'Default' }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Event</span>
                        <strong>{{ $activity->event ?? 'N/A' }}</strong>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- User Information Card -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">User Information</h5>
            </div>
            <div class="card-body">
                @if($activity->causer)
                <div class="text-center mb-3">
                    <div class="user-avatar-lg mx-auto mb-3">
                        {{ substr($activity->causer->name, 0, 1) }}
                    </div>
                    <h5>{{ $activity->causer->name }}</h5>
                    <p class="text-muted">{{ $activity->causer->email }}</p>
                    <span class="badge bg-primary">{{ ucfirst($activity->causer->user_type) }}</span>
                </div>
                
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Staff ID</span>
                        <strong>{{ $activity->causer->staff_id }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Department</span>
                        <strong>{{ $activity->causer->department ?? 'N/A' }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Last Login</span>
                        <strong>{{ $activity->causer->last_login_at ? $activity->causer->last_login_at->diffForHumans() : 'Never' }}</strong>
                    </div>
                </div>
                
                <div class="mt-3 text-center">
                    <a href="{{ route('admin.users.show', $activity->causer->id) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-user me-1"></i> View User Profile
                    </a>
                    <a href="{{ route('admin.logs.user-timeline', $activity->causer->id) }}" class="btn btn-sm btn-outline-info">
                        <i class="fas fa-history me-1"></i> View Activity Timeline
                    </a>
                </div>
                @else
                <div class="text-center py-3">
                    <i class="fas fa-robot fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">System-generated activity</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Subject Information -->
        @if($activity->subject)
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Subject Information</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Type</span>
                        <strong>{{ class_basename($activity->subject_type) }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>ID</span>
                        <strong>{{ $activity->subject_id }}</strong>
                    </div>
                    @if(method_exists($activity->subject, 'getName'))
                    <div class="list-group-item">
                        <span class="d-block">Name</span>
                        <strong>{{ $activity->subject->getName() }}</strong>
                    </div>
                    @endif
                </div>
                
                <div class="mt-3 text-center">
                    @if($activity->subject_type == \App\Models\User::class)
                        <a href="{{ route('admin.users.show', $activity->subject_id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-external-link-alt me-1"></i> View Subject
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-md-8">
        <!-- Action Details Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Action Details</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle fa-2x"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="alert-heading mb-1">{{ ucfirst($activity->description) }}</h5>
                            <p class="mb-0">Activity performed by {{ $activity->causer->name ?? 'System' }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Properties -->
                <div class="mt-4">
                    <h6 class="border-bottom pb-2 mb-3">Properties</h6>
                    
                    @if($activity->properties && count($activity->properties) > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Property</th>
                                    <th>Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activity->properties as $key => $value)
                                <tr>
                                    <td><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}</strong></td>
                                    <td>
                                        @if(is_array($value) || is_object($value))
                                            <pre class="mb-0 small"><code>{{ json_encode($value, JSON_PRETTY_PRINT) }}</code></pre>
                                        @elseif(is_bool($value))
                                            <span class="badge bg-{{ $value ? 'success' : 'danger' }}">
                                                {{ $value ? 'True' : 'False' }}
                                            </span>
                                        @elseif(filter_var($value, FILTER_VALIDATE_URL))
                                            <a href="{{ $value }}" target="_blank" class="text-decoration-none">
                                                {{ Str::limit($value, 50) }}
                                            </a>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Raw JSON View -->
                    <div class="mt-3">
                        <button class="btn btn-sm btn-outline-secondary" type="button" 
                                data-bs-toggle="collapse" data-bs-target="#rawJson">
                            <i class="fas fa-code me-1"></i> View Raw JSON
                        </button>
                        <div class="collapse mt-2" id="rawJson">
                            <pre class="bg-light p-3 rounded"><code>{{ json_encode($activity->properties, JSON_PRETTY_PRINT) }}</code></pre>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-empty-set fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No properties recorded for this activity</p>
                    </div>
                    @endif
                </div>
                
                <!-- Additional Information -->
                <div class="mt-4">
                    <h6 class="border-bottom pb-2 mb-3">Additional Information</h6>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">IP Address</h6>
                                    <p class="card-text">
                                        <code>{{ $activity->getExtraProperty('ip') ?? 'N/A' }}</code>
                                    </p>
                                    @if($activity->getExtraProperty('ip'))
                                    <a href="https://whatismyipaddress.com/ip/{{ $activity->getExtraProperty('ip') }}" 
                                       target="_blank" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-search me-1"></i> Lookup IP
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">User Agent</h6>
                                    <p class="card-text small">
                                        {{ $activity->getExtraProperty('user_agent') ?? 'N/A' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Activities -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Related Activities</h5>
            </div>
            <div class="card-body">
                @if($relatedActivities->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Action</th>
                                <th>Subject</th>
                                <th>View</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($relatedActivities as $related)
                            <tr>
                                <td>
                                    <small>{{ $related->created_at->format('M d, H:i') }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($related->description) }}</span>
                                </td>
                                <td>
                                    <small>
                                        {{ class_basename($related->subject_type) }}
                                        @if($related->subject_id)
                                            #{{ $related->subject_id }}
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <a href="{{ route('admin.logs.show', $related->id) }}" 
                                       class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-3">
                    <p class="text-muted mb-0">No related activities found</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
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
    
    pre code {
        font-size: 0.8rem;
        line-height: 1.4;
    }
    
    .table-sm td, .table-sm th {
        padding: 0.5rem;
    }
</style>
@endsection