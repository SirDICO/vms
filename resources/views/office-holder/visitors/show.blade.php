@extends('layouts.app')

@section('title', 'Visitor Details - VMS')

@section('page-title', 'Visitor Details')
@section('page-description', 'Detailed information about visitor')

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- Visitor Information Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Visitor Information</h5>
            </div>
            <div class="card-body">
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
                    <h4>{{ $visitor->full_name }}</h4>
                    <div class="d-flex justify-content-center gap-2 mb-2">
                        {!! $visitor->visit_type_badge !!}
                        {!! $visitor->status_badge !!}
                    </div>
                </div>
                
                <dl class="row">
                    <dt class="col-sm-4">Visitor Code:</dt>
                    <dd class="col-sm-8">{{ $visitor->visitor_code }}</dd>
                    
                    <dt class="col-sm-4">Phone:</dt>
                    <dd class="col-sm-8">{{ $visitor->phone }}</dd>
                    
                    <dt class="col-sm-4">Email:</dt>
                    <dd class="col-sm-8">{{ $visitor->email ?? 'N/A' }}</dd>
                    
                    <dt class="col-sm-4">Company:</dt>
                    <dd class="col-sm-8">{{ $visitor->company ?? 'N/A' }}</dd>
                    
                    <dt class="col-sm-4">Address:</dt>
                    <dd class="col-sm-8">{{ $visitor->address ?? 'N/A' }}</dd>
                    
                    <dt class="col-sm-4">Tag Number:</dt>
                    <dd class="col-sm-8">{{ $visitor->visitor_tag_number ?? 'N/A' }}</dd>
                </dl>
            </div>
        </div>
        
        <!-- Visit Information Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Visit Information</h5>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-5">Purpose:</dt>
                    <dd class="col-sm-7">{{ $visitor->purpose ?? 'N/A' }}</dd>
                    
                    <dt class="col-sm-5">Scheduled Time:</dt>
                    <dd class="col-sm-7">{{ $visitor->formattedScheduledTime }}</dd>
                    
                    <dt class="col-sm-5">Check-in Time:</dt>
                    <dd class="col-sm-7">{{ $visitor->formattedCheckInTime }}</dd>
                    
                    <dt class="col-sm-5">Check-out Time:</dt>
                    <dd class="col-sm-7">{{ $visitor->formattedCheckOutTime }}</dd>
                    
                    <dt class="col-sm-5">Meeting Start:</dt>
                    <dd class="col-sm-7">{{ $visitor->meeting_start_time ? $visitor->meeting_start_time->format('M d, Y h:i A') : 'N/A' }}</dd>
                    
                    <dt class="col-sm-5">Meeting End:</dt>
                    <dd class="col-sm-7">{{ $visitor->meeting_end_time ? $visitor->meeting_end_time->format('M d, Y h:i A') : 'N/A' }}</dd>
                    
                    <dt class="col-sm-5">Waiting Time:</dt>
                    <dd class="col-sm-7">{{ $visitor->waiting_time }}</dd>
                    
                    <dt class="col-sm-5">Meeting Duration:</dt>
                    <dd class="col-sm-7">{{ $visitor->meeting_duration }}</dd>
                    
                    <dt class="col-sm-5">Total Duration:</dt>
                    <dd class="col-sm-7">{{ $visitor->duration }}</dd>
                </dl>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <!-- Quick Actions Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @if($visitor->status == 'waiting')
                    <button type="button" class="btn btn-success" onclick="startMeeting({{ $visitor->id }})">
                        <i class="fas fa-handshake me-2"></i> Start Meeting
                    </button>
                    @endif
                    
                    @if($visitor->status == 'in_meeting')
                    <button type="button" class="btn btn-secondary" onclick="endMeeting({{ $visitor->id }})">
                        <i class="fas fa-sign-out-alt me-2"></i> End Meeting
                    </button>
                    @endif
                    
                    @if(in_array($visitor->status, ['scheduled', 'waiting']))
                    <button type="button" class="btn btn-warning" onclick="reschedule({{ $visitor->id }})">
                        <i class="fas fa-calendar-alt me-2"></i> Reschedule
                    </button>
                    <button type="button" class="btn btn-danger" onclick="cancelVisit({{ $visitor->id }})">
                        <i class="fas fa-times me-2"></i> Cancel Visit
                    </button>
                    @endif
                    
                    <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addMeetingNoteModal">
                        <i class="fas fa-sticky-note me-2"></i> Add Meeting Note
                    </button>
                    
                    <a href="{{ route('office-holder.visitors') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Meeting Notes Card -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Meeting Notes</h5>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addMeetingNoteModal">
                    <i class="fas fa-plus me-1"></i> Add Note
                </button>
            </div>
            <div class="card-body">
                @if($meetingNotes->count() > 0)
                <div class="timeline">
                    @foreach($meetingNotes as $note)
                    <div class="timeline-item">
                        <div class="timeline-time">
                            {{ $note->created_at->format('M d, h:i A') }}
                        </div>
                        <div class="timeline-content card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <strong>{{ $note->meeting_type_text }}</strong>
                                        @if($note->meeting_outcome)
                                        <span class="ms-2">{!! $note->outcome_badge !!}</span>
                                        @endif
                                    </div>
                                    <small class="text-muted">{{ $note->created_at->diffForHumans() }}</small>
                                </div>
                                
                                <p class="mb-3">{{ $note->notes }}</p>
                                
                                @if($note->requires_follow_up && $note->follow_up_date)
                                <div class="alert alert-warning py-2 px-3 mb-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>Follow-up Required:</strong> {{ $note->follow_up_action }}
                                            <br>
                                            <small>Due: {{ $note->follow_up_date->format('M d, Y h:i A') }}</small>
                                        </div>
                                        @php
                                            $status = $note->follow_up_status;
                                            $badgeClass = $status == 'overdue' ? 'danger' : ($status == 'due_soon' ? 'warning' : 'info');
                                        @endphp
                                        <span class="badge bg-{{ $badgeClass }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                                    </div>
                                </div>
                                @endif
                                
                                @if($note->is_confidential)
                                <div class="mt-2">
                                    <small class="text-danger">
                                        <i class="fas fa-lock me-1"></i> Confidential Note
                                    </small>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-sticky-note fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No meeting notes recorded yet.</p>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMeetingNoteModal">
                        <i class="fas fa-plus me-2"></i> Add First Note
                    </button>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Activity Log Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Activity Log</h5>
            </div>
            <div class="card-body">
                @if($visitor->logs->count() > 0)
                <div class="activity-feed">
                    @foreach($visitor->logs()->latest()->take(10)->get() as $log)
                    <div class="feed-item">
                        <div class="feed-icon">
                            <i class="{{ $log->action_icon }}"></i>
                        </div>
                        <div class="feed-content">
                            <div class="feed-text">{{ $log->formatted_details }}</div>
                            <div class="feed-time">{{ $log->formatted_time }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-muted mb-0">No activity recorded for this visitor.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add Meeting Note Modal -->
<div class="modal fade" id="addMeetingNoteModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Meeting Note</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="meetingNotesForm">
                @csrf
                <input type="hidden" name="visitor_id" value="{{ $visitor->id }}">
                
                <div class="modal-body">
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
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveMeetingNote()">Save Note</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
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

    function saveMeetingNote() {
        const form = document.getElementById('meetingNotesForm');
        
        // Basic validation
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
                $('#addMeetingNoteModal').modal('hide');
                form.reset();
                $('#followUpSection').hide();
                location.reload();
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

    $(document).ready(function() {
        // Toggle follow-up section
        $('#requires_follow_up').change(function() {
            if ($(this).is(':checked')) {
                $('#followUpSection').slideDown();
            } else {
                $('#followUpSection').slideUp();
            }
        });
    });
</script>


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

.timeline-content {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.activity-feed {
    position: relative;
    padding-left: 40px;
}

.activity-feed::before {
    content: '';
    position: absolute;
    left: 20px;
    top: 0;
    bottom: 0;
    width: 2px;
    background-color: #e9ecef;
}

.feed-item {
    position: relative;
    margin-bottom: 20px;
}

.feed-icon {
    position: absolute;
    left: -35px;
    top: 0;
    width: 30px;
    height: 30px;
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1;
}

.feed-content {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.feed-text {
    margin-bottom: 5px;
}

.feed-time {
    font-size: 0.85rem;
    color: #6c757d;
}
</style>
@endsection