@extends('layouts.app')

@section('title', 'Visitor Details - VMS')

@section('page-title', 'Visitor Details')
@section('page-description', 'Complete visitor information and timeline')

@section('header-actions')
    <div class="d-flex">
        <a href="{{ route('receptionist.current-visitors') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-2"></i> Back to Current Visitors
        </a>
        
        @if(in_array($visitor->status, ['waiting', 'in_meeting', 'checked_in']))
            <button type="button" class="btn btn-warning me-2"
                    onclick="checkoutVisitor({{ $visitor->id }}, '{{ route('receptionist.visitor.checkout', $visitor->id) }}')"
                    title="Checkout Visitor">
                <i class="fas fa-sign-out-alt me-2"></i> Checkout
            </button>
        @endif
        
        @if($visitor->status === 'waiting')
            <button type="button" class="btn btn-success me-2"
                    onclick="startMeeting({{ $visitor->id }}, '{{ route('receptionist.visitor.start-meeting', $visitor->id) }}')"
                    title="Start Meeting">
                <i class="fas fa-handshake me-2"></i> Start Meeting
            </button>
        @endif
        
        @if(!in_array($visitor->status, ['checked_out', 'cancelled']))
            <button type="button" class="btn btn-danger"
                    onclick="cancelVisit({{ $visitor->id }}, '{{ route('receptionist.visitor.cancel', $visitor->id) }}')"
                    title="Cancel Visit">
                <i class="fas fa-times me-2"></i> Cancel
            </button>
        @endif
    </div>
@endsection

@section('content')
<div class="row">
    <!-- Left Column - Visitor Information -->
    <div class="col-md-4 mb-4">
        <!-- Visitor Profile Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user-circle me-2"></i>Visitor Profile
                </h5>
            </div>
            <div class="card-body">
                <!-- Visitor Photo -->
                <div class="text-center mb-4">
                    @if($visitor->live_image_path)
                        @php
                            // Check if file exists in public folder
                            $imagePath = public_path($visitor->live_image_path);
                        @endphp
                        
                        @if(file_exists($imagePath))
                            <img src="{{ asset($visitor->live_image_path) }}" 
                                 alt="{{ $visitor->full_name }}" 
                                 class="rounded-circle border" 
                                 width="150" height="150"
                                 style="object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" 
                                 style="width: 150px; height: 150px; border: 3px solid #ddd;">
                                <i class="fas fa-user fa-4x text-muted"></i>
                            </div>
                            <div class="mt-2 text-warning">
                                <small><i class="fas fa-exclamation-triangle"></i> Photo not found</small>
                            </div>
                        @endif
                    @else
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" 
                             style="width: 150px; height: 150px; border: 3px solid #ddd;">
                            <i class="fas fa-user fa-4x text-muted"></i>
                        </div>
                        <div class="mt-2 text-muted">
                            <small>No photo taken</small>
                        </div>
                    @endif
                    <h4 class="mt-3 mb-1">{{ $visitor->full_name }}</h4>
                    <div class="d-flex justify-content-center gap-2 mb-2">
                        <span class="badge bg-primary">{{ $visitor->visitor_code }}</span>
                        <span class="badge bg-info">{{ $visitor->visitor_tag_number }}</span>
                    </div>
                    {!! $visitor->status_badge !!}
                </div>

                <!-- Visitor Details Table -->
                <table class="table table-sm table-borderless">
                    <tr>
                        <th width="40%"><i class="fas fa-phone me-2 text-muted"></i>Phone</th>
                        <td>{{ $visitor->phone }}</td>
                    </tr>
                    @if($visitor->email)
                    <tr>
                        <th><i class="fas fa-envelope me-2 text-muted"></i>Email</th>
                        <td>{{ $visitor->email }}</td>
                    </tr>
                    @endif
                    @if($visitor->company)
                    <tr>
                        <th><i class="fas fa-building me-2 text-muted"></i>Company</th>
                        <td>{{ $visitor->company }}</td>
                    </tr>
                    @endif
                    <tr>
                        <th><i class="fas fa-tag me-2 text-muted"></i>Visit Type</th>
                        <td>{!! $visitor->visit_type_badge !!}</td>
                    </tr>
                    @if($visitor->address)
                    <tr>
                        <th><i class="fas fa-map-marker-alt me-2 text-muted"></i>Address</th>
                        <td class="small">{{ $visitor->address }}</td>
                    </tr>
                    @endif
                    <tr>
                        <th><i class="fas fa-user-tie me-2 text-muted"></i>To See</th>
                        <td>
                            <strong>{{ $visitor->officeHolder->name ?? 'N/A' }}</strong>
                            @if($visitor->officeHolder->department ?? false)
                                <br>
                                <small class="text-muted">{{ $visitor->officeHolder->department }}</small>
                            @endif
                        </td>
                    </tr>
                </table>

                <!-- Purpose -->
                <div class="mt-4">
                    <h6><i class="fas fa-bullseye me-2"></i>Purpose of Visit</h6>
                    <div class="bg-light p-3 rounded">
                        {{ $visitor->purpose }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Visit Timeline Card -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i>Visit Timeline
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline-vertical">
                    <!-- Check-in -->
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Checked In</h6>
                            <p class="mb-0">
                                {{ $visitor->check_in_time ? $visitor->check_in_time->format('M d, Y h:i A') : 'Not checked in' }}
                            </p>
                            @if($visitor->checkInBy)
                                <small class="text-muted">By: {{ $visitor->checkInBy->name }}</small>
                            @endif
                        </div>
                    </div>

                    <!-- Meeting Start -->
                    @if($visitor->meeting_start_time)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Meeting Started</h6>
                            <p class="mb-0">
                                {{ $visitor->meeting_start_time->format('M d, Y h:i A') }}
                            </p>
                            @if($visitor->waiting_time_minutes)
                                <small class="text-muted">Waited: {{ $visitor->waiting_time }}</small>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Meeting End -->
                    @if($visitor->meeting_end_time)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-info">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Meeting Ended</h6>
                            <p class="mb-0">
                                {{ $visitor->meeting_end_time->format('M d, Y h:i A') }}
                            </p>
                            @if($visitor->meeting_start_time)
                                <small class="text-muted">Duration: {{ $visitor->meeting_duration }}</small>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Check-out -->
                    @if($visitor->check_out_time)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-secondary">
                            <i class="fas fa-sign-out-alt"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Checked Out</h6>
                            <p class="mb-0">
                                {{ $visitor->check_out_time->format('M d, Y h:i A') }}
                            </p>
                            @if($visitor->checkOutBy)
                                <small class="text-muted">By: {{ $visitor->checkOutBy->name }}</small>
                            @endif
                            @if($visitor->duration_minutes)
                                <small class="text-muted">Total Visit: {{ $visitor->duration }}</small>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column - Detailed Information -->
    <div class="col-md-8 mb-4">
        <!-- Current Status Card -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Current Status
                </h5>
                <div>
                    @if($visitor->status === 'waiting')
                        <span class="badge bg-warning">
                            <i class="fas fa-clock me-1"></i> {{ $visitor->waiting_time }}
                        </span>
                    @elseif($visitor->status === 'in_meeting')
                        <span class="badge bg-success">
                            <i class="fas fa-handshake me-1"></i> {{ $visitor->meeting_duration }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    @if($visitor->status === 'waiting')
                    <div class="col-md-6">
                        <div class="card card-warning">
                            <div class="d-flex">
                                <i class="fas fa-clock fa-2x me-3"></i>
                                <div>
                                    <h5 class="card-heading">Visitor is Waiting</h5>
                                    <p class="mb-0">
                                        @php
                                            $waitingMinutes = $visitor->check_in_time 
                                                ? \Carbon\Carbon::now()->diffInMinutes($visitor->check_in_time) 
                                                : 0;
                                        @endphp
                                        Has been waiting for <strong>{{ $visitor->getCurrentWaitingTime() }}</strong>
                                        @if($waitingMinutes > 30)
                                            <br>
                                            <span class="text-danger">
                                                <i class="fas fa-exclamation-triangle"></i> Long wait time
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-info">
                            <div class="d-flex">
                                <i class="fas fa-user-tie fa-2x me-3"></i>
                                <div>
                                    <h5 class="card-heading">Office Holder</h5>
                                    <p class="mb-0">
                                        <strong>{{ $visitor->officeHolder->name ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $visitor->officeHolder->department ?? '' }}</small>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @elseif($visitor->status === 'in_meeting')
                    <div class="col-md-6">
                        <div class="card card-success">
                            <div class="d-flex">
                                <i class="fas fa-handshake fa-2x me-3"></i>
                                <div>
                                    <h5 class="card-heading">Meeting in Progress</h5>
                                    <p class="mb-0">
                                        Started at <strong>{{ $visitor->meeting_start_time->format('h:i A') }}</strong>
                                        <br>
                                        Duration: <strong>{{ $visitor->meeting_duration }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-primary">
                            <div class="d-flex">
                                <i class="fas fa-building fa-2x me-3"></i>
                                <div>
                                    <h5 class="card-heading">Location</h5>
                                    <p class="mb-0">
                                        <strong>Meeting Room/Office</strong>
                                        <br>
                                        <small class="text-muted">With {{ $visitor->officeHolder->name ?? 'N/A' }}</small>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @elseif($visitor->status === 'checked_out')
                    <div class="col-md-12">
                        <div class="card card-secondary">
                            <div class="d-flex">
                                <i class="fas fa-check-circle fa-2x me-3"></i>
                                <div>
                                    <h5 class="card-heading">Visit Completed</h5>
                                    <p class="mb-0">
                                        Checked out at <strong>{{ $visitor->check_out_time->format('h:i A') }}</strong>
                                        <br>
                                        Total visit duration: <strong>{{ $visitor->duration }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Additional Notes Card -->
        @if($visitor->notes)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-sticky-note me-2"></i>Additional Notes
                </h5>
            </div>
            <div class="card-body">
                <div class="bg-light p-3 rounded">
                    {!! nl2br(e($visitor->notes)) !!}
                </div>
            </div>
        </div>
        @endif

        <!-- Activity Log Card -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i>Activity Log
                </h5>
                <small class="text-muted">{{ $visitor->logs->count() }} activities</small>
            </div>
            <div class="card-body">
                @if($visitor->logs->count() > 0)
                <div class="timeline-vertical">
                    @foreach($visitor->logs->sortByDesc('created_at') as $log)
                    <div class="timeline-item">
                        <div class="timeline-marker" style="background-color: {{ $log->action === 'check_in' ? '#3498db' : ($log->action === 'check_out' ? '#95a5a6' : ($log->action === 'meeting_started' ? '#27ae60' : ($log->action === 'cancelled' ? '#e74c3c' : '#f39c12'))) }}">
                            <i class="{{ $log->action_icon }}"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-1">
                                    {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                </h6>
                                <small class="text-muted">{{ $log->created_at->format('h:i A') }}</small>
                            </div>
                            <p class="mb-1">{{ $log->formatted_details }}</p>
                            @if($log->user)
                                <small class="text-muted">By: {{ $log->user->name }}</small>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No activity logs found for this visitor.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    
    .timeline-vertical {
        position: relative;
        padding-left: 40px;
    }
    
    .timeline-item {
        position: relative;
        padding-bottom: 25px;
        border-left: 2px solid #e9ecef;
        margin-left: 10px;
    }
    
    .timeline-marker {
        position: absolute;
        left: -40px;
        top: 0;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }
    
    .timeline-content {
        padding-left: 15px;
    }
    
    .timeline-item:last-child {
        padding-bottom: 0;
    }
    
    .table-borderless th {
        font-weight: 500;
        color: #666;
    }
    
    .table-borderless td {
        font-weight: 400;
    }
</style>
@endpush

@push('styles')
<style>
    /* Badge Styles */
    .badge {
        display: inline-block;
        padding: 0.25em 0.6em;
        font-size: 0.75em;
        font-weight: 600;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: 0.25rem;
    }
    
    .bg-primary {
        background-color: #0d6efd !important;
        color: white !important;
    }
    
    .bg-info {
        background-color: #0dcaf0 !important;
        color: black !important;
    }
    
    .bg-success {
        background-color: #198754 !important;
        color: white !important;
    }
    
    .bg-warning {
        background-color: #ffc107 !important;
        color: black !important;
    }
    
    .bg-danger {
        background-color: #dc3545 !important;
        color: white !important;
    }
    
    .bg-secondary {
        background-color: #6c757d !important;
        color: white !important;
    }
    
    .bg-dark {
        background-color: #212529 !important;
        color: white !important;
    }
    
    .bg-light {
        background-color: #f8f9fa !important;
        color: black !important;
    }
</style>
@endpush

@push('scripts')
<script>
    function checkoutVisitor(visitorId, url) {
        const reason = prompt('Enter checkout notes (optional):');
        
        $.ajax({
            url: url,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                reason: reason || ''
            },
            success: function(data) {
                alert('Visitor checked out successfully!');
                location.reload();
            },
            error: function(xhr) {
                alert('Failed to checkout visitor: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }
    
    function startMeeting(visitorId, url) {
        if (!confirm('Mark meeting as started?')) return;
        
        $.ajax({
            url: url,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(data) {
                alert('Meeting started! Visitor is now in meeting.');
                location.reload();
            },
            error: function(xhr) {
                alert('Failed to start meeting: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }
    
    function cancelVisit(visitorId, url) {
        const reason = prompt('Enter reason for cancellation:');
        if (!reason) return;
        
        $.ajax({
            url: url,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                reason: reason
            },
            success: function(data) {
                alert('Visit cancelled!');
                location.reload();
            },
            error: function(xhr) {
                alert('Failed to cancel visit: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }
    
    function notifyOfficeHolder(visitorId, url) {
        if (!confirm('Send notification to office holder?')) return;
        
        $.ajax({
            url: url,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                reminder: true
            },
            success: function(data) {
                alert('Notification sent successfully!');
            },
            error: function(xhr) {
                alert('Failed to send notification: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }
</script>
@endpush