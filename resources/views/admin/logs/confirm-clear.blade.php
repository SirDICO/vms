@extends('layouts.app')

@section('title', 'Confirm Clear All Logs - Admin Dashboard')

@section('page-title', 'Confirm Clear All Activity Logs')
@section('page-description', 'Warning: This action cannot be undone')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Confirm Clear All Activity Logs
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-danger">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-skull-crossbones fa-2x"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="alert-heading mb-2">DANGER ZONE</h5>
                            <p class="mb-1">You are about to clear <strong>ALL</strong> activity logs from the system.</p>
                            <p class="mb-0">This action is <strong>PERMANENT</strong> and <strong>CANNOT BE UNDONE</strong>.</p>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <h6 class="alert-heading">What will be deleted:</h6>
                    <ul class="mb-0">
                        <li>All user activity records</li>
                        <li>All system audit logs</li>
                        <li>All property change histories</li>
                        <li>All IP address records</li>
                        <li>All action timestamps</li>
                    </ul>
                </div>
                
                <div class="alert alert-warning">
                    <h6 class="alert-heading">Consequences:</h6>
                    <ul class="mb-0">
                        <li>Complete loss of audit trail</li>
                        <li>Inability to track user actions</li>
                        <li>Loss of compliance records</li>
                        <li>No recovery possible</li>
                    </ul>
                </div>
                
                <div class="text-center mt-4">
                    <h4 class="text-danger mb-4">Are you absolutely sure?</h4>
                    
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('admin.logs.index') }}" class="btn btn-lg btn-secondary">
                            <i class="fas fa-times me-2"></i> Cancel
                        </a>
                        <form method="POST" action="{{ route('admin.logs.clear-all') }}">
                            @csrf
                            <input type="hidden" name="confirm" value="1">
                            <button type="submit" class="btn btn-lg btn-danger">
                                <i class="fas fa-trash-alt me-2"></i> YES, CLEAR ALL LOGS
                            </button>
                        </form>
                    </div>
                    
                    <div class="mt-4">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i>
                            This action will be logged and cannot be reversed
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Statistics Card -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Current Log Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="display-4 text-danger">{{ \Spatie\Activitylog\Models\Activity::count() }}</div>
                        <small class="text-muted">Total Logs</small>
                    </div>
                    <div class="col-md-4">
                        <div class="display-4 text-warning">{{ \Spatie\Activitylog\Models\Activity::whereDate('created_at', today())->count() }}</div>
                        <small class="text-muted">Today's Logs</small>
                    </div>
                    <div class="col-md-4">
                        <div class="display-4 text-info">{{ \Spatie\Activitylog\Models\Activity::distinct('causer_id')->count('causer_id') }}</div>
                        <small class="text-muted">Active Users</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .display-4 {
        font-size: 2.5rem;
        font-weight: 300;
        line-height: 1.2;
    }
</style>
@endsection