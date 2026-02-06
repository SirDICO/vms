@extends('layouts.app')

@section('title', 'Current Visitors - VMS')

@section('page-title', 'Current Visitors')
@section('page-description', 'Visitors currently in the building')

@section('header-actions')
    <a href="{{ route('receptionist.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stat-card bg-primary text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fas fa-user-clock"></i>
                        </div>
                        <h2 class="stat-number">{{ $visitors->where('status', 'waiting')->count() }}</h2>
                        <p class="stat-label text-light">Waiting</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-success text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h2 class="stat-number">{{ $visitors->where('status', 'in_meeting')->count() }}</h2>
                        <p class="stat-label text-light">In Meeting</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-info text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h2 class="stat-number">{{ $visitors->where('status', 'checked_in')->count() }}</h2>
                        <p class="stat-label text-light">Checked In</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-warning text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h2 class="stat-number">{{ $visitors->count() }}</h2>
                        <p class="stat-label text-light">Total Current</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Current Visitors Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Current Visitors</h5>
                <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                        <i class="fas fa-filter me-1"></i> Filter by Status
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('receptionist.current-visitors') }}">All Status</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('receptionist.current-visitors', ['status' => 'waiting']) }}">Waiting</a></li>
                        <li><a class="dropdown-item" href="{{ route('receptionist.current-visitors', ['status' => 'in_meeting']) }}">In Meeting</a></li>
                        <li><a class="dropdown-item" href="{{ route('receptionist.current-visitors', ['status' => 'checked_in']) }}">Checked In</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                @if($visitors->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Visitor</th>
                                <th>To See</th>
                                <th>Check-in Time</th>
                                <th>Status</th>
                                <th>Waiting Time</th>
                                <th>Meeting Duration</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($visitors as $visitor)
                            <tr class="@if($visitor->status === 'waiting' && $visitor->waiting_time_minutes > 30) table-warning @endif">
                                <td>
                                    <strong>{{ $visitor->full_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $visitor->company }}</small>
                                    <br>
                                    <small class="text-muted">Tag: {{ $visitor->visitor_tag_number }}</small>
                                </td>
                                <td>
                                    {{ $visitor->officeHolder->name ?? 'N/A' }}
                                    <br>
                                    <small class="text-muted">{{ $visitor->officeHolder->department ?? '' }}</small>
                                </td>
                                <td>
                                    {{ $visitor->check_in_time->format('h:i A') }}
                                    <br>
                                    <small class="text-muted">{{ $visitor->check_in_time->format('M d') }}</small>
                                </td>
                                <td>
                                    {!! $visitor->status_badge !!}
                                    @if($visitor->status === 'waiting' && $visitor->waiting_time_minutes > 30)
                                        <br>
                                        <small class="text-danger">
                                            <i class="fas fa-exclamation-triangle"></i> Long wait
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($visitor->status === 'waiting')
                                        @php
                                            $waitingMinutes = $visitor->check_in_time 
                                                ? \Carbon\Carbon::now()->diffInMinutes($visitor->check_in_time) 
                                                : 0;
                                        @endphp
                                        <strong class="{{ $waitingMinutes > 30 ? 'text-danger' : 'text-dark' }}">
                                            {{ $visitor->getCurrentWaitingTime() }}
                                        </strong>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($visitor->status === 'in_meeting')
                                        <strong class="text-success">
                                            {{ $visitor->getCurrentMeetingDuration() }}
                                        </strong>
                                        <br>
                                        <small class="text-muted">
                                            Started: {{ $visitor->meeting_start_time->format('h:i A') }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <!-- View Details -->
                                        <a href="{{ route('receptionist.visitor.show', $visitor->id) }}" 
                                           class="btn btn-outline-primary"
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <!-- Status Specific Actions -->
                                        @if($visitor->status === 'waiting')
                                            <button type="button" class="btn btn-outline-info" 
                                                    onclick="notifyOfficeHolder({{ $visitor->id }}, '{{ route('receptionist.visitor.notify', $visitor->id) }}')"
                                                    title="Notify Office Holder">
                                                <i class="fas fa-bell"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-success"
                                                    onclick="startMeeting({{ $visitor->id }}, '{{ route('receptionist.visitor.start-meeting', $visitor->id) }}')"
                                                    title="Start Meeting">
                                                <i class="fas fa-handshake"></i>
                                            </button>
                                        @endif
                                        
                                        <!-- Checkout Button (for all current visitors except those already checked out) -->
                                        @if(in_array($visitor->status, ['waiting', 'in_meeting', 'checked_in']))
                                            <button type="button" class="btn btn-outline-warning"
                                                    onclick="checkoutVisitor({{ $visitor->id }}, '{{ route('receptionist.visitor.checkout', $visitor->id) }}')"
                                                    title="Checkout Visitor">
                                                <i class="fas fa-sign-out-alt"></i>
                                            </button>
                                        @endif
                                        
                                        <!-- Cancel Button -->
                                        <button type="button" class="btn btn-outline-danger"
                                                onclick="cancelVisit({{ $visitor->id }}, '{{ route('receptionist.visitor.cancel', $visitor->id) }}')"
                                                title="Cancel Visit">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        Showing {{ $visitors->firstItem() }} to {{ $visitors->lastItem() }} of {{ $visitors->total() }} visitors
                    </div>
                    <div>
                        {{ $visitors->links() }}
                    </div>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No current visitors found</h5>
                    <p class="text-muted mb-4">There are no visitors currently in the building</p>
                    <a href="{{ route('receptionist.checkin') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i> Check-in a Visitor
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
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
</script>

@push('styles')
<style>
    .table-warning {
        background-color: rgba(255, 193, 7, 0.1);
    }
    
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    
    .stat-card {
        text-align: center;
        padding: 15px;
        margin-bottom: 0;
    }
    
    .stat-icon {
        font-size: 2rem;
        margin-bottom: 10px;
        opacity: 0.9;
    }
    
    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.9;
    }
</style>
@endpush