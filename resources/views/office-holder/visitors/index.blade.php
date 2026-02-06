@extends('layouts.app')

@section('title', 'My Visitors - VMS')

@section('page-title', 'My Visitors')
@section('page-description', 'View and manage all visitors assigned to me')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-0">Visitor List</h5>
                <small class="text-muted">Total Visitors: {{ $visitors->total() }}</small>
            </div>
            <div class="col-md-6">
                <button type="button" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#filtersModal">
                    <i class="fas fa-filter me-2"></i> Filters
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if($visitors->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Visitor Code</th>
                        <th>Visitor Details</th>
                        <th>Visit Info</th>
                        <th>Status</th>
                        <th>Timeline</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($visitors as $visitor)
                    <tr>
                        <td>
                            <strong>{{ $visitor->visitor_code }}</strong>
                            <br>
                            <small class="text-muted">ID: {{ $visitor->id }}</small>
                        </td>
                        <td>
                            <strong>{{ $visitor->full_name }}</strong>
                            <br>
                            <small class="text-muted">
                                {{ $visitor->phone }}<br>
                                {{ $visitor->company ?? 'No company' }}
                            </small>
                        </td>
                        <td>
                            {!! $visitor->visit_type_badge !!}
                            <br>
                            <small class="text-muted">
                                {{ Str::limit($visitor->purpose, 50) }}
                            </small>
                        </td>
                        <td>{!! $visitor->status_badge !!}</td>
                        <td>
                            @if($visitor->check_in_time)
                                <small>Check-in: {{ $visitor->check_in_time->format('M d, h:i A') }}</small>
                                <br>
                            @endif
                            @if($visitor->check_out_time)
                                <small>Check-out: {{ $visitor->check_out_time->format('M d, h:i A') }}</small>
                            @endif
                            @if($visitor->scheduled_time && !$visitor->check_in_time)
                                <small>Scheduled: {{ $visitor->scheduled_time->format('M d, h:i A') }}</small>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('office-holder.visitor.show', $visitor->id) }}" 
                                   class="btn btn-outline-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                @if($visitor->status == 'waiting')
                                <button type="button" class="btn btn-outline-success"
                                        onclick="startMeeting({{ $visitor->id }})"
                                        title="Start Meeting">
                                    <i class="fas fa-handshake"></i>
                                </button>
                                @endif
                                
                                @if($visitor->status == 'in_meeting')
                                <button type="button" class="btn btn-outline-secondary"
                                        onclick="endMeeting({{ $visitor->id }})"
                                        title="End Meeting">
                                    <i class="fas fa-sign-out-alt"></i>
                                </button>
                                @endif
                                
                                @if(in_array($visitor->status, ['scheduled', 'waiting']))
                                <button type="button" class="btn btn-outline-warning"
                                        onclick="reschedule({{ $visitor->id }})"
                                        title="Reschedule">
                                    <i class="fas fa-calendar-alt"></i>
                                </button>
                                <button type="button" class="btn btn-outline-danger"
                                        onclick="cancelVisit({{ $visitor->id }})"
                                        title="Cancel">
                                    <i class="fas fa-times"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $visitors->links() }}
        </div>
        
        @else
        <div class="text-center py-5">
            <i class="fas fa-users fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No visitors found</h5>
            <p class="text-muted">Try adjusting your filters or check back later.</p>
        </div>
        @endif
    </div>
</div>

<!-- Filters Modal -->
<div class="modal fade" id="filtersModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Filter Visitors</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="GET" action="{{ route('office-holder.visitors') }}">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_from" class="form-label">From Date</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" 
                                   value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="date_to" class="form-label">To Date</label>
                            <input type="date" class="form-control" id="date_to" name="date_to"
                                   value="{{ request('date_to') }}">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">All Statuses</option>
                                <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="waiting" {{ request('status') == 'waiting' ? 'selected' : '' }}>Waiting</option>
                                <option value="checked_in" {{ request('status') == 'checked_in' ? 'selected' : '' }}>Checked In</option>
                                <option value="in_meeting" {{ request('status') == 'in_meeting' ? 'selected' : '' }}>In Meeting</option>
                                <option value="checked_out" {{ request('status') == 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="no_show" {{ request('status') == 'no_show' ? 'selected' : '' }}>No Show</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="visit_type" class="form-label">Visit Type</label>
                            <select class="form-select" id="visit_type" name="visit_type">
                                <option value="">All Types</option>
                                <option value="official" {{ request('visit_type') == 'official' ? 'selected' : '' }}>Official</option>
                                <option value="personal" {{ request('visit_type') == 'personal' ? 'selected' : '' }}>Personal</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="{{ request('search') }}" placeholder="Search by name, phone, company, or visitor code">
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="{{ route('office-holder.visitors') }}" class="btn btn-outline-secondary">Clear All</a>
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Visitor Details Modal (for quick view) -->
<div class="modal fade" id="visitorDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Visitor Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="visitorDetailsContent">
                <!-- Content will be loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<script>
// Function to view visitor details in modal
function viewVisitorDetails(visitorId) {
    $.ajax({
        url: '{{ route("office-holder.visitor.show", ":id") }}'.replace(':id', visitorId),
        method: 'GET',
        success: function(data) {
            $('#visitorDetailsContent').html(data);
            $('#visitorDetailsModal').modal('show');
        },
        error: function(xhr) {
            console.error('Error:', xhr);
            alert('Error loading visitor details');
        }
    });
}

// Functions for visitor actions
function startMeeting(visitorId) {
    if (!confirm('Start meeting with this visitor?')) return;
    
    $.ajax({
        url: '/office-holder/visitor/' + visitorId + '/start-meeting',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(data) {
            alert('Meeting started successfully!');
            location.reload();
        },
        error: function(xhr) {
            console.error('Error:', xhr);
            alert('Error starting meeting: ' + (xhr.responseJSON?.message || 'Unknown error'));
        }
    });
}

function endMeeting(visitorId) {
    if (!confirm('End meeting with this visitor?')) return;
    
    $.ajax({
        url: '/office-holder/visitor/' + visitorId + '/end-meeting',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(data) {
            alert('Meeting ended successfully!');
            location.reload();
        },
        error: function(xhr) {
            console.error('Error:', xhr);
            alert('Error ending meeting: ' + (xhr.responseJSON?.message || 'Unknown error'));
        }
    });
}

function reschedule(visitorId) {
    const newTime = prompt('Enter new date and time (YYYY-MM-DD HH:MM):');
    if (!newTime) return;
    
    $.ajax({
        url: '/office-holder/visitor/' + visitorId + '/reschedule',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            new_time: newTime
        },
        success: function(data) {
            alert('Visit rescheduled successfully!');
            location.reload();
        },
        error: function(xhr) {
            console.error('Error:', xhr);
            alert('Error rescheduling: ' + (xhr.responseJSON?.message || 'Unknown error'));
        }
    });
}

function cancelVisit(visitorId) {
    const reason = prompt('Enter reason for cancellation:');
    if (!reason) return;
    
    $.ajax({
        url: '/office-holder/visitor/' + visitorId + '/cancel',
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
            console.error('Error:', xhr);
            alert('Error cancelling: ' + (xhr.responseJSON?.message || 'Unknown error'));
        }
    });
}
</script>

<style>
.table td {
    vertical-align: middle;
}

.badge {
    font-size: 0.8em;
}

.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}
</style>
@endsection