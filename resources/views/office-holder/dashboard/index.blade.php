@extends('layouts.app')

@section('title', 'My Dashboard - VMS')

@section('page-title', 'My Dashboard')
@section('page-description', 'Visitor appointments and meetings')

@section('content')
<div class="row">
    <!-- Personal Stats -->
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-user-clock"></i>
                </div>
                <h2 class="stat-number">{{ $waitingVisitors }}</h2>
                <p class="stat-label text-light">Waiting Now</p>
                @if($waitingVisitors > 0)
                <div class="mt-2">
                    <small>{{ $longWaitVisitors }} >30 mins</small>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-success text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <h2 class="stat-number">{{ $todayVisitors }}</h2>
                <p class="stat-label text-light">Today's Total</p>
                <div class="mt-2">
                    <small>{{ $scheduledToday }} scheduled</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-calendar-week"></i>
                </div>
                <h2 class="stat-number">{{ $weeklyVisitors }}</h2>
                <p class="stat-label text-light">This Week</p>
                <div class="mt-2">
                    <small>{{ $completedThisWeek }} completed</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-info text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h2 class="stat-number">{{ $monthlyVisitors }}</h2>
                <p class="stat-label text-light">This Month</p>
                <div class="mt-2">
                    <small>Avg: {{ $averageDailyVisitors }}/day</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Currently Waiting Visitors -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Visitors Waiting to See You</h5>
                <span class="badge bg-warning">{{ $waitingVisitors }} waiting</span>
            </div>
            <div class="card-body">
                @if($myWaitingVisitors->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Visitor</th>
                                <th>Company</th>
                                <th>Check-in Time</th>
                                <th>Waiting Time</th>
                                <th>Purpose</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($myWaitingVisitors as $visitor)
                            <tr class="{{ $visitor->waiting_time_minutes > 30 ? 'table-warning' : '' }}">
                                <td>
                                    <strong>{{ $visitor->full_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $visitor->phone }}</small>
                                </td>
                                <td>{{ $visitor->company ?? 'N/A' }}</td>
                                <td>
                                    {{ $visitor->check_in_time->format('h:i A') }}
                                    <br>
                                    <small class="text-muted">{{ $visitor->check_in_time->format('M d') }}</small>
                                </td>
                                <td>
                                    @if($visitor->waiting_time_minutes)
                                        <strong class="{{ $visitor->waiting_time_minutes > 30 ? 'text-danger' : '' }}">
                                            {{ $visitor->waiting_time }}
                                        </strong>
                                        @if($visitor->waiting_time_minutes > 30)
                                            <br>
                                            <small class="text-danger">
                                                <i class="fas fa-exclamation-triangle"></i> Please attend
                                            </small>
                                        @endif
                                    @else
                                        <span class="text-muted">Calculating...</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ Str::limit($visitor->purpose, 50) }}</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-success"
                                                onclick="startMeeting({{ $visitor->id }})"
                                                title="Start Meeting">
                                            <i class="fas fa-handshake"></i> Start
                                        </button>
                                        <a href="{{ route('office-holder.visitor.show', $visitor->id) }}" 
                                           class="btn btn-outline-primary"
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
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
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-user-check fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No visitors are currently waiting for you.</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Today's Schedule -->
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Today's Schedule</h5>
                <a href="{{ route('office-holder.visitors') }}?date_from={{ date('Y-m-d') }}&date_to={{ date('Y-m-d') }}" 
                   class="btn btn-sm btn-outline-primary">View Full Schedule</a>
            </div>
            <div class="card-body">
                @if($todaysSchedule->count() > 0)
                <div class="timeline">
                    @foreach($todaysSchedule as $visit)
                    <div class="timeline-item {{ $visit->status == 'completed' ? 'completed' : '' }}">
                        <div class="timeline-time">
                            {{ $visit->scheduled_time ? $visit->scheduled_time->format('h:i A') : 'ASAP' }}
                        </div>
                        <div class="timeline-content">
                            <h6 class="mb-1">{{ $visit->full_name }}</h6>
                            <p class="mb-1 text-muted">{{ Str::limit($visit->purpose, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    {{ $visit->company ?? 'No company' }}
                                </small>
                                <span class="badge {{ $visit->status == 'completed' ? 'bg-success' : 'bg-primary' }}">
                                    {{ ucfirst($visit->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No scheduled visits for today.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Right Column with Quick Actions -->
    <div class="col-md-4 mb-4">
        <!-- Quick Actions Card -->
        <div class="card mb-4">
            

            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Quick Actions</h5>
                <button type="button" class="btn btn-sm btn-light" onclick="refreshDashboard()" title="Refresh">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <form action="{{ route('office-holder.visitors') }}" method="GET">
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" name="search" 
                                   placeholder="Search visitor...">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
                <!-- Add Meeting Note Button -->
                <div class="d-grid mb-3">
                    <button type="button" class="btn btn-primary" onclick="addMeetingNote()">
                        <i class="fas fa-sticky-note me-2"></i> Add Meeting Note
                    </button>
                </div>
                
                <!-- Visitor Management Section -->
                <div class="mb-3">
                    <h6 class="text-muted mb-2">Visitor Management</h6>
                    <div class="d-grid gap-2">
                        <!-- View All Visitors -->
                        <a href="{{ route('office-holder.visitors') }}" class="btn btn-outline-primary text-start">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-users me-2"></i> All Visitors
                                </div>
                                <span class="badge bg-primary">{{ $monthlyVisitors }}</span>
                            </div>
                        </a>
                        
                        <!-- Today's Visitors -->
                        <a href="{{ route('office-holder.visitors') }}?date_from={{ date('Y-m-d') }}&date_to={{ date('Y-m-d') }}" 
                           class="btn btn-outline-success text-start">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-calendar-day me-2"></i> Today's Visitors
                                </div>
                                <span class="badge bg-success">{{ $todayVisitors }}</span>
                            </div>
                        </a>
                        
                        <!-- Waiting Visitors -->
                        @if($waitingVisitors > 0)
                        <a href="{{ route('office-holder.visitors') }}?status=waiting" 
                           class="btn btn-outline-warning text-start">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-clock me-2"></i> Waiting Now
                                </div>
                                <span class="badge bg-warning">{{ $waitingVisitors }}</span>
                            </div>
                        </a>
                        @endif
                    </div>
                </div>
                
                <!-- Reports & Analytics Section -->
                <div class="mb-3">
                    <h6 class="text-muted mb-2">Reports & Analytics</h6>
                    <div class="d-grid gap-2">
                        <!-- Weekly Report -->
                        <a href="{{ route('office-holder.visitors') }}?date_from={{ date('Y-m-d', strtotime('monday this week')) }}&date_to={{ date('Y-m-d', strtotime('sunday this week')) }}" 
                           class="btn btn-outline-info text-start">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-chart-line me-2"></i> This Week
                                </div>
                                <span class="badge bg-info">{{ $weeklyVisitors }}</span>
                            </div>
                        </a>
                        
                        <!-- Monthly Report -->
                        <a href="{{ route('office-holder.visitors') }}?date_from={{ date('Y-m-01') }}&date_to={{ date('Y-m-t') }}" 
                           class="btn btn-outline-secondary text-start">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-chart-bar me-2"></i> This Month
                                </div>
                                <span class="badge bg-secondary">{{ $monthlyVisitors }}</span>
                            </div>
                        </a>
                        
                        <!-- Completed Meetings -->
                        <a href="{{ route('office-holder.visitors') }}?status=checked_out" 
                           class="btn btn-outline-success text-start">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-check-circle me-2"></i> Completed
                                </div>
                                <span class="badge bg-success">{{ $completedToday }} today</span>
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Advanced Filters Section -->
                <div>
                    <h6 class="text-muted mb-2">Quick Filters</h6>
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="{{ route('office-holder.visitors') }}?status=scheduled" 
                               class="btn btn-outline-info w-100 text-start">
                                <small><i class="fas fa-calendar me-1"></i> Scheduled</small>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('office-holder.visitors') }}?visit_type=official" 
                               class="btn btn-outline-primary w-100 text-start">
                                <small><i class="fas fa-briefcase me-1"></i> Official</small>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('office-holder.visitors') }}?visit_type=personal" 
                               class="btn btn-outline-info w-100 text-start">
                                <small><i class="fas fa-user-friends me-1"></i> Personal</small>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('office-holder.visitors') }}?status=in_meeting" 
                               class="btn btn-outline-success w-100 text-start">
                                <small><i class="fas fa-handshake me-1"></i> In Meeting</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Stats Footer -->
            <div class="card-footer">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="small text-muted">Avg Wait</div>
                        <div class="fw-bold">{{ $averageWaitTime }}</div>
                    </div>
                    <div class="col-4">
                        <div class="small text-muted">Avg Meeting</div>
                        <div class="fw-bold">{{ $averageMeetingTime }}</div>
                    </div>
                    <div class="col-4">
                        <div class="small text-muted">Daily Avg</div>
                        <div class="fw-bold">{{ $averageDailyVisitors }}</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Visitor Statistics Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Visitor Statistics</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Today's Completed</span>
                        <strong>{{ $completedToday }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Avg. Meeting Time</span>
                        <strong>{{ $averageMeetingTime }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Avg. Wait Time</span>
                        <strong>{{ $averageWaitTime }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Visitors This Month</span>
                        <strong>{{ $monthlyVisitors }}</strong>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Upcoming Scheduled Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Upcoming Scheduled</h5>
            </div>
            <div class="card-body">
                @if($upcomingScheduled->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($upcomingScheduled as $visit)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>{{ $visit->full_name }}</strong>
                                <br>
                                <small class="text-muted">{{ $visit->company ?? 'No company' }}</small>
                            </div>
                            <small class="text-muted">{{ $visit->scheduled_time->format('M d, h:i A') }}</small>
                        </div>
                        <small class="text-muted">{{ Str::limit($visit->purpose, 50) }}</small>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-muted mb-0">No upcoming scheduled visits.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Meeting Notes Modal -->
<div class="modal fade" id="meetingNotesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Meeting Note</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="meetingNotesForm">
                    @csrf
                    <div class="mb-3">
                        <label for="visitor_id" class="form-label">Visitor *</label>
                        <select class="form-select" id="visitor_id" name="visitor_id" required>
                            <option value="">Select Visitor</option>
                            @foreach($myRecentVisitors as $visitor)
                                <option value="{{ $visitor->id }}">{{ $visitor->full_name }} - {{ $visitor->company ?? 'No company' }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Meeting Notes *</label>
                        <textarea class="form-control" id="notes" name="notes" rows="5" required
                                  placeholder="Enter meeting discussion, decisions, action items..."></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="meeting_type" class="form-label">Meeting Type</label>
                            <select class="form-select" id="meeting_type" name="meeting_type">
                                <option value="in_person">In Person</option>
                                <option value="phone">Phone Call</option>
                                <option value="virtual">Virtual Meeting</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="meeting_outcome" class="form-label">Outcome</label>
                            <select class="form-select" id="meeting_outcome" name="meeting_outcome">
                                <option value="">Select Outcome</option>
                                <option value="successful">Successful</option>
                                <option value="needs_follow_up">Needs Follow-up</option>
                                <option value="unsuccessful">Unsuccessful</option>
                                <option value="rescheduled">Rescheduled</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="requires_follow_up" name="requires_follow_up" value="1">
                                <label class="form-check-label" for="requires_follow_up">Requires Follow-up</label>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_confidential" name="is_confidential" value="1">
                                <label class="form-check-label" for="is_confidential">Confidential Note</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3" id="followUpSection" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="follow_up_action" class="form-label">Follow-up Action</label>
                                <input type="text" class="form-control" id="follow_up_action" name="follow_up_action">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="follow_up_date" class="form-label">Follow-up Date</label>
                                <input type="datetime-local" class="form-control" id="follow_up_date" name="follow_up_date">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveMeetingNote()">Save Note</button>
            </div>
        </div>
    </div>
</div>

<script>
function refreshDashboard() {
    // Show loading state
    const refreshBtn = event.currentTarget;
    refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    refreshBtn.disabled = true;
    
    // Refresh the page after 1 second
    setTimeout(() => {
        location.reload();
    }, 1000);
}

// Auto-refresh dashboard every 5 minutes
setTimeout(() => {
    if (confirm('Refresh dashboard to see latest visitor updates?')) {
        location.reload();
    }
}, 300000); // 5 minutes

function startMeeting(visitorId) {
    if (!confirm('Start meeting with this visitor?')) return;
    
    $.ajax({
        url: '/office-holder/visitor/' + visitorId + '/start-meeting',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(data) {
            alert('Meeting started! You can add notes after the meeting.');
            location.reload();
        },
        error: function(xhr) {
            console.error('Error:', xhr);
            alert('Error starting meeting: ' + (xhr.responseJSON?.message || 'Unknown error'));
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

function addMeetingNote() {
    $('#meetingNotesModal').modal('show');
}

function saveMeetingNote() {
    const form = document.getElementById('meetingNotesForm');
    
    // Basic validation
    if (!form.visitor_id.value) {
        alert('Please select a visitor');
        return;
    }
    
    if (!form.notes.value.trim()) {
        alert('Please enter meeting notes');
        return;
    }
    
    const formData = new FormData(form);
    
    $.ajax({
        url: '{{ route("office-holder.meeting-notes.store") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(data) {
            alert('Meeting note saved successfully!');
            $('#meetingNotesModal').modal('hide');
            form.reset();
            $('#followUpSection').hide();
        },
        error: function(xhr) {
            console.error('Error:', xhr);
            let errorMessage = 'Error saving meeting note';
            
            if (xhr.responseJSON?.message) {
                errorMessage += ': ' + xhr.responseJSON.message;
            } else if (xhr.responseJSON?.errors) {
                const errors = Object.values(xhr.responseJSON.errors).flat();
                errorMessage += ': ' + errors.join(', ');
            }
            
            alert(errorMessage);
        }
    });
}

function showNotification(title, message) {
    if (!("Notification" in window)) return;
    
    if (Notification.permission === "granted") {
        new Notification(title, { 
            body: message, 
            icon: '/favicon.ico',
            tag: 'visitor-waiting'
        });
    } else if (Notification.permission !== "denied") {
        Notification.requestPermission().then(permission => {
            if (permission === "granted") {
                new Notification(title, { 
                    body: message, 
                    icon: '/favicon.ico',
                    tag: 'visitor-waiting'
                });
            }
        });
    }
}

// Document ready functions
$(document).ready(function() {
    // Auto-refresh waiting list every 60 seconds
    setInterval(function() {
        updateWaitingList();
    }, 60000);
    
    // Toggle follow-up section
    $('#requires_follow_up').change(function() {
        if ($(this).is(':checked')) {
            $('#followUpSection').slideDown();
        } else {
            $('#followUpSection').slideUp();
        }
    });
    
    // Internal function for updating waiting list
    function updateWaitingList() {
        $.ajax({
            url: '{{ route("office-holder.waiting-list") }}',
            method: 'GET',
            success: function(data) {
                if (data.count > 0) {
                    // Update waiting count badge
                    $('.card-header .badge').text(data.count + ' waiting');
                    
                    // Show notification if new visitors
                    const currentCount = parseInt($('.stat-number').first().text());
                    if (data.count > currentCount) {
                        showNotification('New Visitor', 'A new visitor is waiting to see you');
                    }
                }
            },
            error: function(xhr) {
                console.error('Error updating waiting list:', xhr);
            }
        });
    }
    
    // Request notification permission on page load
    if ("Notification" in window && Notification.permission !== "denied") {
        Notification.requestPermission();
    }
});
</script>


<style>
    /* Quick Actions Card Styles */
    .btn-outline-primary.text-start,
    .btn-outline-success.text-start,
    .btn-outline-warning.text-start,
    .btn-outline-info.text-start,
    .btn-outline-secondary.text-start {
        text-align: left;
        transition: all 0.2s ease;
    }

    .btn-outline-primary.text-start:hover,
    .btn-outline-success.text-start:hover,
    .btn-outline-warning.text-start:hover,
    .btn-outline-info.text-start:hover,
    .btn-outline-secondary.text-start:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    /* Badge styling in buttons */
    .btn .badge {
        font-size: 0.7em;
        padding: 0.25em 0.6em;
    }

    /* Quick filters buttons */
    .btn-smaller {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
    }

    /* Card footer stats */
    .card-footer .col-4 {
        border-right: 1px solid #e9ecef;
    }

    .card-footer .col-4:last-child {
        border-right: none;
    }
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
    
    .timeline-item.completed::before {
        background-color: #27ae60;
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
    
    .table-warning {
        background-color: rgba(255, 193, 7, 0.1);
    }
    
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
</style>
@endsection