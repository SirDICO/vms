@extends('layouts.app')

@section('title', 'Visitor Details - VMS')

@section('page-title', 'Visitor Details')
@section('page-description', 'Detailed information about visitor')

@section('header-actions')
<div class="btn-group" role="group">
    <a href="{{ route('admin.visitors.index') }}" class="btn btn-outline-primary">
        <i class="fas fa-arrow-left me-1"></i> Back to List
    </a>
    <a href="{{ route('admin.visitors.edit', $visitor->id) }}" class="btn btn-warning">
        <i class="fas fa-edit me-1"></i> Edit
    </a>
    @if(in_array($visitor->status, ['checked_out', 'cancelled', 'no_show']))
    <button type="button" class="btn btn-danger" onclick="confirmDelete()">
        <i class="fas fa-trash me-1"></i> Delete
    </button>
    @endif
</div>
@endsection

@section('content')
<div class="row">
    <!-- Visitor Information -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Visitor Information</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="mb-3">
                        <div style="width: 100px; height: 100px; background: #f8f9fa; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; border: 3px solid #2c3e50;">
                            <i class="fas fa-user fa-3x text-muted"></i>
                        </div>
                    </div>
                    <h4>{{ $visitor->full_name }}</h4>
                    <p class="text-muted">{{ $visitor->company }}</p>
                </div>
                
                <dl class="row">
                    <dt class="col-sm-5">Visitor Code:</dt>
                    <dd class="col-sm-7"><strong>{{ $visitor->visitor_code }}</strong></dd>
                    
                    <dt class="col-sm-5">Tag Number:</dt>
                    <dd class="col-sm-7">{{ $visitor->visitor_tag_number ?? 'N/A' }}</dd>
                    
                    <dt class="col-sm-5">Email:</dt>
                    <dd class="col-sm-7">{{ $visitor->email ?? 'N/A' }}</dd>
                    
                    <dt class="col-sm-5">Phone:</dt>
                    <dd class="col-sm-7">{{ $visitor->phone }}</dd>
                    
                    <dt class="col-sm-5">Address:</dt>
                    <dd class="col-sm-7">{{ $visitor->address ?? 'N/A' }}</dd>
                    
                    <dt class="col-sm-5">Visit Type:</dt>
                    <dd class="col-sm-7">{!! $visitor->visit_type_badge !!}</dd>
                    
                    <dt class="col-sm-5">Purpose:</dt>
                    <dd class="col-sm-7">{{ $visitor->purpose }}</dd>
                    
                    <dt class="col-sm-5">Status:</dt>
                    <dd class="col-sm-7">{!! $visitor->status_badge !!}</dd>
                </dl>
            </div>
        </div>
        
        <!-- Statistics -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Visitor Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <h3 class="text-primary">{{ $totalVisits }}</h3>
                        <small class="text-muted">Total Visits</small>
                    </div>
                    <div class="col-4">
                        <h3 class="text-success">
                            @if($avgVisitDuration)
                                {{ floor($avgVisitDuration) }}m
                            @else
                                N/A
                            @endif
                        </h3>
                        <small class="text-muted">Avg Duration</small>
                    </div>
                    <div class="col-4">
                        <h3 class="text-info">
                            @if($visitor->waiting_time_minutes)
                                {{ $visitor->waiting_time }}
                            @else
                                N/A
                            @endif
                        </h3>
                        <small class="text-muted">Wait Time</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Office Holder -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Host Information</h5>
            </div>
            <div class="card-body">
                @if($visitor->officeHolder)
                <div class="d-flex align-items-center mb-3">
                    <div style="width: 50px; height: 50px; background: #3498db; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; color: white; font-weight: bold;">
                        {{ substr($visitor->officeHolder->name, 0, 1) }}
                    </div>
                    <div>
                        <h6 class="mb-0">{{ $visitor->officeHolder->name }}</h6>
                        <small class="text-muted">{{ $visitor->officeHolder->appointment }}</small>
                    </div>
                </div>
                
                <dl class="row mb-0">
                    <dt class="col-sm-5">Department:</dt>
                    <dd class="col-sm-7">{{ $visitor->officeHolder->department }}</dd>
                    
                    <dt class="col-sm-5">Phone:</dt>
                    <dd class="col-sm-7">{{ $visitor->officeHolder->phone ?? 'N/A' }}</dd>
                    
                    <dt class="col-sm-5">Email:</dt>
                    <dd class="col-sm-7">{{ $visitor->officeHolder->email }}</dd>
                </dl>
                @else
                <p class="text-muted mb-0">No office holder assigned</p>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Timeline & Details -->
    <div class="col-md-8">
        <!-- Visit Timeline -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Visit Timeline</h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @if($visitor->scheduled_time)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-info"></div>
                        <div class="timeline-content">
                            <h6>Scheduled Appointment</h6>
                            <p class="mb-1">{{ $visitor->scheduled_time->format('M d, Y h:i A') }}</p>
                            <small class="text-muted">Scheduled time</small>
                        </div>
                    </div>
                    @endif
                    
                    @if($visitor->check_in_time)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6>Checked In</h6>
                            <p class="mb-1">{{ $visitor->check_in_time->format('M d, Y h:i A') }}</p>
                            <small class="text-muted">
                                By: {{ $visitor->checkInBy->name ?? 'System' }}
                            </small>
                        </div>
                    </div>
                    @endif
                    
                    @if($visitor->meeting_start_time)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6>Meeting Started</h6>
                            <p class="mb-1">{{ $visitor->meeting_start_time->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($visitor->meeting_end_time)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-secondary"></div>
                        <div class="timeline-content">
                            <h6>Meeting Ended</h6>
                            <p class="mb-1">{{ $visitor->meeting_end_time->format('M d, Y h:i A') }}</p>
                            @if($visitor->meeting_duration != 'N/A')
                            <small class="text-muted">Duration: {{ $visitor->meeting_duration }}</small>
                            @endif
                        </div>
                    </div>
                    @endif
                    
                    @if($visitor->check_out_time)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-dark"></div>
                        <div class="timeline-content">
                            <h6>Checked Out</h6>
                            <p class="mb-1">{{ $visitor->check_out_time->format('M d, Y h:i A') }}</p>
                            <small class="text-muted">
                                By: {{ $visitor->checkOutBy->name ?? 'System' }}
                            </small>
                            @if($visitor->duration != 'N/A')
                            <br>
                            <small class="text-muted">Total visit: {{ $visitor->duration }}</small>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Activity Log -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Activity Log</h5>
                <span class="badge bg-primary">{{ $visitor->logs->count() }} entries</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Action</th>
                                <th>User</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($visitor->logs as $log)
                            <tr>
                                <td>{{ $log->created_at->format('M d, h:i A') }}</td>
                                <td>
                                    <span class="badge bg-light text-dark">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span>
                                </td>
                                <td>{{ $log->user->name ?? 'System' }}</td>
                                <td>{{ $log->formatted_details }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No activity logs found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Meeting Notes -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Meeting Notes</h5>
                <span class="badge bg-success">{{ $visitor->meetingNotes->count() }} notes</span>
            </div>
            <div class="card-body">
                @forelse($visitor->meetingNotes as $note)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="mb-0">{{ $note->officeHolder->name ?? 'N/A' }}</h6>
                                <small class="text-muted">{{ $note->created_at->format('M d, Y h:i A') }}</small>
                            </div>
                            <div>
                                {!! $note->importance_badge !!}
                                @if($note->meeting_outcome)
                                {!! $note->outcome_badge !!}
                                @endif
                            </div>
                        </div>
                        <p class="mb-2">{{ $note->notes }}</p>
                        @if($note->follow_up_date)
                        <div class="alert alert-warning py-2 px-3 mb-2">
                            <small>
                                <i class="fas fa-clock me-1"></i>
                                Follow-up: {{ $note->follow_up_date->format('M d, Y') }}
                            </small>
                        </div>
                        @endif
                        @if($note->decision_taken)
                        <div class="alert alert-info py-2 px-3 mb-0">
                            <small>
                                <i class="fas fa-check-circle me-1"></i>
                                <strong>Decision:</strong> {{ $note->decision_taken }}
                            </small>
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-muted text-center mb-0">No meeting notes available</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Recent Visits (Same Person) -->
@if($recentVisits->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Previous Visits by Same Person</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>To See</th>
                                <th>Purpose</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Duration</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentVisits as $previousVisit)
                            <tr>
                                <td>{{ $previousVisit->created_at->format('M d, Y') }}</td>
                                <td>{{ $previousVisit->officeHolder->name ?? 'N/A' }}</td>
                                <td>{{ Str::limit($previousVisit->purpose, 50) }}</td>
                                <td>
                                    @if($previousVisit->check_in_time)
                                    {{ $previousVisit->check_in_time->format('h:i A') }}
                                    @else
                                    N/A
                                    @endif
                                </td>
                                <td>
                                    @if($previousVisit->check_out_time)
                                    {{ $previousVisit->check_out_time->format('h:i A') }}
                                    @else
                                    N/A
                                    @endif
                                </td>
                                <td>{{ $previousVisit->duration }}</td>
                                <td>{!! $previousVisit->status_badge !!}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Delete Form -->
<form id="deleteForm" method="POST" action="{{ route('admin.visitors.destroy', $visitor->id) }}" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
    function confirmDelete() {
        if (confirm('Are you sure you want to delete this visitor record? This action cannot be undone.')) {
            document.getElementById('deleteForm').submit();
        }
    }
</script>

<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }
    
    .timeline-marker {
        position: absolute;
        left: -30px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: #ddd;
    }
    
    .timeline-content {
        padding-left: 10px;
    }
    
    .timeline-content h6 {
        margin-bottom: 5px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .timeline-content p {
        margin-bottom: 2px;
        font-size: 0.85rem;
    }
    
    .timeline-content small {
        font-size: 0.75rem;
    }
</style>
@endsection