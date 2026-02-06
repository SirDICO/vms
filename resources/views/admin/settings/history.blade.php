@extends('layouts.app')

@section('title', 'Setting History - Admin Dashboard')

@section('page-title', 'History: ' . $setting->display_name)
@section('page-description', 'Audit log for setting changes')

@section('header-actions')
    <a href="{{ route('admin.settings.edit', $setting->id) }}" class="btn btn-primary">
        <i class="fas fa-edit me-2"></i> Edit Setting
    </a>
    <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i> Back to Settings
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- Setting Info Card -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $setting->display_name }}</h5>
                <p class="card-text">
                    <small class="text-muted">
                        <code>{{ $setting->key }}</code>
                    </small>
                </p>
                
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Category</span>
                        <strong>{{ ucfirst($setting->category) }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Current Value</span>
                        <strong class="text-truncate" style="max-width: 150px;" title="{{ $setting->value }}">
                            {{ Str::limit($setting->value, 30) }}
                        </strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Data Type</span>
                        <strong>{{ ucfirst($setting->data_type) }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Created By</span>
                        <strong>{{ $setting->creator->name ?? 'System' }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Last Updated</span>
                        <strong>{{ $setting->updated_at->diffForHumans() }}</strong>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">Activity Stats</h6>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <h2>{{ $activities->total() }}</h2>
                    <p class="text-muted mb-0">Total Changes</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <!-- Activity Timeline -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Change History</h5>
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
                        </div>
                        <div class="timeline-content">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">
                                        {{ ucfirst($activity->description) }}
                                    </h6>
                                    <p class="mb-1">
                                        <small>
                                            By: <strong>{{ $activity->causer->name ?? 'System' }}</strong>
                                            @if($activity->properties && isset($activity->properties['ip']))
                                                | IP: {{ $activity->properties['ip'] }}
                                            @endif
                                        </small>
                                    </p>
                                </div>
                                <span class="badge bg-info">
                                    {{ $activity->created_at->diffForHumans() }}
                                </span>
                            </div>
                            
                            @if($activity->properties && isset($activity->properties['old_value']))
                            <div class="mt-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-header py-1">
                                                <small>Old Value</small>
                                            </div>
                                            <div class="card-body py-2">
                                                <code class="small">{{ $activity->properties['old_value'] }}</code>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-header py-1">
                                                <small>New Value</small>
                                            </div>
                                            <div class="card-body py-2">
                                                <code class="small">{{ $activity->properties['new_value'] }}</code>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            @if($activity->properties && count($activity->properties) > 0)
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-info" type="button" 
                                        data-bs-toggle="collapse" 
                                        data-bs-target="#details{{ $activity->id }}">
                                    <i class="fas fa-chevron-down me-1"></i> Details
                                </button>
                                <div class="collapse mt-2" id="details{{ $activity->id }}">
                                    <pre class="bg-light p-2 small"><code>{{ json_encode($activity->properties, JSON_PRETTY_PRINT) }}</code></pre>
                                </div>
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
                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                    <h4>No History Found</h4>
                    <p class="text-muted">No changes have been made to this setting yet.</p>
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
    
    pre code {
        font-size: 0.8rem;
        line-height: 1.4;
    }
</style>
@endsection