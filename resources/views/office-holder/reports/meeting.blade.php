@extends('layouts.app')

@section('title', 'Meeting Report - VMS')

@section('page-title', 'Meeting Analysis Report')
@section('page-description', 'Detailed analysis of meeting notes and outcomes')

@section('content')
<div class="row">
    <!-- Filters Card -->
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Report Filters</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('office-holder.reports.meeting') }}">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="date_from" class="form-label">From Date</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" 
                                   value="{{ request('date_from', date('Y-m-01')) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="date_to" class="form-label">To Date</label>
                            <input type="date" class="form-control" id="date_to" name="date_to"
                                   value="{{ request('date_to', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="meeting_type" class="form-label">Meeting Type</label>
                            <select class="form-select" id="meeting_type" name="meeting_type">
                                <option value="">All Types</option>
                                <option value="in_person" {{ request('meeting_type') == 'in_person' ? 'selected' : '' }}>In Person</option>
                                <option value="phone" {{ request('meeting_type') == 'phone' ? 'selected' : '' }}>Phone Call</option>
                                <option value="virtual" {{ request('meeting_type') == 'virtual' ? 'selected' : '' }}>Virtual Meeting</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="meeting_outcome" class="form-label">Outcome</label>
                            <select class="form-select" id="meeting_outcome" name="meeting_outcome">
                                <option value="">All Outcomes</option>
                                <option value="successful" {{ request('meeting_outcome') == 'successful' ? 'selected' : '' }}>Successful</option>
                                <option value="needs_follow_up" {{ request('meeting_outcome') == 'needs_follow_up' ? 'selected' : '' }}>Needs Follow-up</option>
                                <option value="unsuccessful" {{ request('meeting_outcome') == 'unsuccessful' ? 'selected' : '' }}>Unsuccessful</option>
                                <option value="rescheduled" {{ request('meeting_outcome') == 'rescheduled' ? 'selected' : '' }}>Rescheduled</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="requires_follow_up" name="requires_follow_up" value="1" 
                                       {{ request('requires_follow_up') ? 'checked' : '' }}>
                                <label class="form-check-label" for="requires_follow_up">
                                    Requires Follow-up Only
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_confidential" name="is_confidential" value="1"
                                       {{ request('is_confidential') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_confidential">
                                    Confidential Notes Only
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="has_follow_up" name="has_follow_up" value="1"
                                       {{ request('has_follow_up') ? 'checked' : '' }}>
                                <label class="form-check-label" for="has_follow_up">
                                    Has Follow-up Action
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('office-holder.reports.meeting') }}" class="btn btn-outline-secondary">Clear Filters</a>
                        <button type="submit" class="btn btn-primary">Generate Report</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Statistics Cards -->
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h2 class="display-4">{{ $totalMeetings }}</h2>
                <p class="mb-0">Total Meetings</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h2 class="display-4">{{ $successfulMeetings }}</h2>
                <p class="mb-0">Successful</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h2 class="display-4">{{ $needsFollowUp }}</h2>
                <p class="mb-0">Needs Follow-up</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h2 class="display-4">{{ $unsuccessfulMeetings }}</h2>
                <p class="mb-0">Unsuccessful</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Meeting Type Distribution -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Meeting Types</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-center">
                    <div style="width: 200px; height: 200px;">
                        <canvas id="meetingTypeChart"></canvas>
                    </div>
                </div>
                <div class="mt-3">
                    @php
                        $types = [
                            'in_person' => ['label' => 'In Person', 'color' => '#3498db', 'count' => $inPersonMeetings],
                            'phone' => ['label' => 'Phone', 'color' => '#2ecc71', 'count' => $phoneMeetings],
                            'virtual' => ['label' => 'Virtual', 'color' => '#9b59b6', 'count' => $virtualMeetings],
                        ];
                    @endphp
                    @foreach($types as $type)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center">
                            <div class="color-box me-2" style="background-color: {{ $type['color'] }}; width: 12px; height: 12px;"></div>
                            <span>{{ $type['label'] }}</span>
                        </div>
                        <div>
                            <span class="badge bg-secondary">{{ $type['count'] }}</span>
                            <small class="text-muted ms-1">
                                @if($totalMeetings > 0)
                                    {{ round(($type['count'] / $totalMeetings) * 100) }}%
                                @else
                                    0%
                                @endif
                            </small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    
    <!-- Meeting Outcomes -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Meeting Outcomes</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-center">
                    <div style="width: 200px; height: 200px;">
                        <canvas id="outcomeChart"></canvas>
                    </div>
                </div>
                <div class="mt-3">
                    @php
                        $outcomes = [
                            'successful' => ['label' => 'Successful', 'color' => '#27ae60', 'count' => $successfulMeetings],
                            'needs_follow_up' => ['label' => 'Needs Follow-up', 'color' => '#f39c12', 'count' => $needsFollowUp],
                            'unsuccessful' => ['label' => 'Unsuccessful', 'color' => '#e74c3c', 'count' => $unsuccessfulMeetings],
                        ];
                    @endphp
                    @foreach($outcomes as $outcome)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center">
                            <div class="color-box me-2" style="background-color: {{ $outcome['color'] }}; width: 12px; height: 12px;"></div>
                            <span>{{ $outcome['label'] }}</span>
                        </div>
                        <div>
                            <span class="badge bg-secondary">{{ $outcome['count'] }}</span>
                            <small class="text-muted ms-1">
                                @if($totalMeetings > 0)
                                    {{ round(($outcome['count'] / $totalMeetings) * 100) }}%
                                @else
                                    0%
                                @endif
                            </small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    
    <!-- Follow-up Statistics -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Follow-up Status</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="position-relative d-inline-block">
                        <canvas id="followUpChart" width="150" height="150"></canvas>
                        <div class="position-absolute top-50 start-50 translate-middle">
                            <h3 class="mb-0">{{ $followUpRequired }}</h3>
                            <small class="text-muted">Required</small>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center">
                            <div class="color-box me-2" style="background-color: #2ecc71; width: 12px; height: 12px;"></div>
                            <span>Completed</span>
                        </div>
                        <div>
                            <span class="badge bg-success">{{ $followUpCompleted }}</span>
                            @if($followUpRequired > 0)
                            <small class="text-muted ms-1">
                                {{ round(($followUpCompleted / $followUpRequired) * 100) }}%
                            </small>
                            @endif
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center">
                            <div class="color-box me-2" style="background-color: #f39c12; width: 12px; height: 12px;"></div>
                            <span>Pending</span>
                        </div>
                        <div>
                            <span class="badge bg-warning">{{ $followUpPending }}</span>
                            @if($followUpRequired > 0)
                            <small class="text-muted ms-1">
                                {{ round(($followUpPending / $followUpRequired) * 100) }}%
                            </small>
                            @endif
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="color-box me-2" style="background-color: #e74c3c; width: 12px; height: 12px;"></div>
                            <span>Overdue</span>
                        </div>
                        @php
                            $followUpOverdue = $followUpRequired - $followUpCompleted - $followUpPending;
                        @endphp
                        <div>
                            <span class="badge bg-danger">{{ $followUpOverdue > 0 ? $followUpOverdue : 0 }}</span>
                            @if($followUpRequired > 0)
                            <small class="text-muted ms-1">
                                {{ round((max($followUpOverdue, 0) / $followUpRequired) * 100) }}%
                            </small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Monthly Meeting Trends -->
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Monthly Meeting Trends</h5>
            </div>
            <div class="card-body">
                @if($monthlyMeetings->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Meetings</th>
                                <th width="70%">Trend</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $maxMeetings = $monthlyMeetings->max('count') ?: 1;
                            @endphp
                            @foreach($monthlyMeetings as $monthData)
                            @php
                                $month = \Carbon\Carbon::parse($monthData->month . '-01');
                                $percentage = ($monthData->count / $maxMeetings) * 100;
                            @endphp
                            <tr>
                                <td>{{ $month->format('M Y') }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $monthData->count }}</span>
                                </td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-primary" role="progressbar" 
                                             style="width: {{ $percentage }}%">
                                            {{ $monthData->count }} meetings
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No monthly meeting data available.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Detailed Meeting Notes -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detailed Meeting Notes</h5>
        <div>
            <form action="{{ route('office-holder.reports.export.meeting') }}" method="POST" class="d-inline">
                @csrf
                <input type="hidden" name="date_from" value="{{ request('date_from', date('Y-m-01')) }}">
                <input type="hidden" name="date_to" value="{{ request('date_to', date('Y-m-d')) }}">
                <input type="hidden" name="meeting_type" value="{{ request('meeting_type') }}">
                <input type="hidden" name="meeting_outcome" value="{{ request('meeting_outcome') }}">
                <input type="hidden" name="requires_follow_up" value="{{ request('requires_follow_up') }}">
                <button type="submit" class="btn btn-sm btn-success">
                    <i class="fas fa-download me-1"></i> Export CSV
                </button>
            </form>
        </div>
    </div>
    <div class="card-body">
        @if($meetingNotes->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Visitor</th>
                        <th>Company</th>
                        <th>Meeting Type</th>
                        <th>Outcome</th>
                        <th>Notes Preview</th>
                        <th>Follow-up</th>
                        <th>Confidential</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($meetingNotes as $note)
                    @php
                        $followUpStatus = $note->follow_up_status;
                        $statusClass = $followUpStatus == 'overdue' ? 'danger' : 
                                     ($followUpStatus == 'due_soon' ? 'warning' : 
                                     ($followUpStatus == 'scheduled' ? 'info' : 'secondary'));
                    @endphp
                    <tr>
                        <td>
                            {{ $note->created_at->format('M d, Y') }}
                            <br>
                            <small class="text-muted">{{ $note->created_at->format('h:i A') }}</small>
                        </td>
                        <td>
                            <strong>{{ $note->visitor->full_name ?? 'N/A' }}</strong>
                            <br>
                            <small class="text-muted">{{ $note->visitor->phone ?? '' }}</small>
                        </td>
                        <td>{{ $note->visitor->company ?? 'N/A' }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $note->meeting_type_text }}</span>
                        </td>
                        <td>
                            @if($note->meeting_outcome)
                                {!! $note->outcome_badge !!}
                            @else
                                <span class="badge bg-secondary">Not set</span>
                            @endif
                        </td>
                        <td>
                            <small>{{ Str::limit($note->notes, 80) }}</small>
                            <br>
                            @if(strlen($note->notes) > 80)
                            <button type="button" class="btn btn-sm btn-link p-0" 
                                    onclick="viewFullNotes({{ $note->id }})">
                                View more
                            </button>
                            @endif
                        </td>
                        <td>
                            @if($note->requires_follow_up && $note->follow_up_date)
                                <span class="badge bg-{{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $followUpStatus)) }}
                                </span>
                                <br>
                                <small class="text-muted">{{ $note->follow_up_date->format('M d, Y') }}</small>
                            @else
                                <span class="text-muted">None</span>
                            @endif
                        </td>
                        <td>
                            @if($note->is_confidential)
                                <span class="badge bg-danger">
                                    <i class="fas fa-lock"></i> Confidential
                                </span>
                            @else
                                <span class="text-muted">No</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $meetingNotes->links() }}
        </div>
        
        @else
        <div class="text-center py-4">
            <i class="fas fa-sticky-note fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No meeting notes found</h5>
            <p class="text-muted">Try adjusting your filters or check back later.</p>
        </div>
        @endif
    </div>
</div>

<!-- Meeting Insights -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i> Meeting Insights</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h6><i class="fas fa-chart-pie text-primary me-2"></i> Distribution Analysis</h6>
                        <ul class="mb-0">
                            <li>Most common meeting type: 
                                <strong>{{ $meetingsByType->sortDesc()->keys()->first() ?? 'N/A' }}</strong>
                            </li>
                            <li>Most common outcome: 
                                <strong>{{ $meetingsByOutcome->sortDesc()->keys()->first() ?? 'N/A' }}</strong>
                            </li>
                            <li>Follow-up rate: 
                                <strong>{{ $totalMeetings > 0 ? round(($followUpRequired / $totalMeetings) * 100) : 0 }}%</strong>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h6><i class="fas fa-tasks text-success me-2"></i> Recommendations</h6>
                        <ul class="mb-0">
                            @if($followUpOverdue > 0)
                            <li><i class="fas fa-exclamation-circle text-danger me-1"></i> Address {{ $followUpOverdue }} overdue follow-ups</li>
                            @endif
                            @if($unsuccessfulMeetings > 0)
                            <li><i class="fas fa-chart-line text-warning me-1"></i> Review {{ $unsuccessfulMeetings }} unsuccessful meetings</li>
                            @endif
                            @if($needsFollowUp > 0)
                            <li><i class="fas fa-calendar-check text-info me-1"></i> Schedule {{ $needsFollowUp }} pending follow-ups</li>
                            @endif
                            <li><i class="fas fa-file-alt text-primary me-1"></i> Ensure all meetings have documented outcomes</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notes Modal -->
<div class="modal fade" id="notesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Meeting Notes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="notesContent">
                <!-- Content will be loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Function to view full notes
function viewFullNotes(noteId) {
    $.ajax({
        url: '/api/meeting-notes/' + noteId,
        method: 'GET',
        success: function(data) {
            $('#notesContent').html(`
                <div class="mb-3">
                    <strong>Visitor:</strong> ${data.visitor_name}<br>
                    <strong>Date:</strong> ${data.date}<br>
                    <strong>Type:</strong> ${data.meeting_type}<br>
                    <strong>Outcome:</strong> ${data.outcome}
                </div>
                <div class="card">
                    <div class="card-body">
                        <h6>Notes:</h6>
                        <p>${data.notes}</p>
                    </div>
                </div>
                ${data.follow_up_action ? `
                <div class="card mt-3">
                    <div class="card-body">
                        <h6>Follow-up Action:</h6>
                        <p>${data.follow_up_action}</p>
                        <small class="text-muted">Due: ${data.follow_up_date}</small>
                    </div>
                </div>` : ''}
            `);
            $('#notesModal').modal('show');
        },
        error: function() {
            $('#notesContent').html('<div class="alert alert-danger">Error loading notes</div>');
            $('#notesModal').modal('show');
        }
    });
}

// Initialize charts when page loads
$(document).ready(function() {
    // Meeting Type Chart
    const typeCtx = document.getElementById('meetingTypeChart').getContext('2d');
    const typeChart = new Chart(typeCtx, {
        type: 'doughnut',
        data: {
            labels: ['In Person', 'Phone', 'Virtual'],
            datasets: [{
                data: [{{ $inPersonMeetings }}, {{ $phoneMeetings }}, {{ $virtualMeetings }}],
                backgroundColor: ['#3498db', '#2ecc71', '#9b59b6'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
    
    // Outcome Chart
    const outcomeCtx = document.getElementById('outcomeChart').getContext('2d');
    const outcomeChart = new Chart(outcomeCtx, {
        type: 'pie',
        data: {
            labels: ['Successful', 'Needs Follow-up', 'Unsuccessful'],
            datasets: [{
                data: [{{ $successfulMeetings }}, {{ $needsFollowUp }}, {{ $unsuccessfulMeetings }}],
                backgroundColor: ['#27ae60', '#f39c12', '#e74c3c'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
    
    // Follow-up Chart
    const followUpCtx = document.getElementById('followUpChart').getContext('2d');
    const followUpChart = new Chart(followUpCtx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'Pending', 'Overdue'],
            datasets: [{
                data: [
                    {{ $followUpCompleted }}, 
                    {{ $followUpPending }}, 
                    {{ max($followUpRequired - $followUpCompleted - $followUpPending, 0) }}
                ],
                backgroundColor: ['#2ecc71', '#f39c12', '#e74c3c'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
    
    // Add hover effects to table rows
    $('tbody tr').hover(
        function() {
            $(this).addClass('table-hover-row');
        },
        function() {
            $(this).removeClass('table-hover-row');
        }
    );
});
</script>

<style>
.color-box {
    display: inline-block;
    border-radius: 2px;
}

.card.bg-light.border-0 {
    transition: transform 0.2s ease;
    height: 100%;
}

.card.bg-light.border-0:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.table-hover-row {
    background-color: rgba(0,123,255,0.05) !important;
}

.progress {
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar {
    border-radius: 10px;
}

.badge {
    font-size: 0.85em;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .display-4 {
        font-size: 2rem;
    }
    
    .table-responsive {
        font-size: 0.9rem;
    }
}
</style>
@endsection