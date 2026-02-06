@extends('layouts.app')

@section('title', "Today's Visitors - VMS")

@section('page-title', "Today's Visitors")
@section('page-description', "Visitors for $todayFormatted ")

@section('header-actions')
    <div class="d-flex">
        <a href="{{ route('receptionist.dashboard') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
        </a>
        <button type="button" class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#exportModal">
            <i class="fas fa-file-export me-2"></i> Export
        </button>
        <a href="{{ route('receptionist.checkin') }}" class="btn btn-primary">
            <i class="fas fa-user-plus me-2"></i> New Check-in
        </a>
    </div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-2 col-6 mb-3">
                <div class="card stat-card bg-primary text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h2 class="stat-number">{{ $totalVisitors }}</h2>
                        <p class="stat-label">Total Today</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card stat-card bg-warning text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fas fa-user-clock"></i>
                        </div>
                        <h2 class="stat-number">{{ $totalVisitorsByStatus['waiting'] }}</h2>
                        <p class="stat-label">Waiting</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card stat-card bg-success text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h2 class="stat-number">{{ $totalVisitorsByStatus['in_meeting'] }}</h2>
                        <p class="stat-label">In Meeting</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card stat-card bg-info text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fas fa-sign-out-alt"></i>
                        </div>
                        <h2 class="stat-number">{{ $totalVisitorsByStatus['checked_out'] }}</h2>
                        <p class="stat-label">Checked Out</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card stat-card bg-danger text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <h2 class="stat-number">{{ $totalVisitorsByStatus['cancelled'] }}</h2>
                        <p class="stat-label">Cancelled</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card stat-card bg-secondary text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h2 class="stat-number">{{ $totalVisitorsByStatus['scheduled'] }}</h2>
                        <p class="stat-label">Scheduled</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Peak Hour Alert -->
        @if($peakHour && $peakHour['count'] > 0)
        <div class="alert alert-info mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-chart-line me-2"></i>
                    <strong>Peak Hour Today:</strong> {{ $peakHour['hour'] }} with {{ $peakHour['count'] }} visitor(s)
                </div>
                <small class="text-muted">Busiest check-in hour of the day</small>
            </div>
        </div>
        @endif

        <!-- Filters Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-filter me-2"></i> Filters
                </h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('receptionist.today-visitors') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <div class="d-flex flex-wrap gap-2">
                                @php
                                    $selectedStatuses = request()->has('status') ? explode(',', request()->status) : [];
                                @endphp
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input status-filter" type="checkbox" value="waiting" 
                                           id="status_waiting" {{ in_array('waiting', $selectedStatuses) || empty($selectedStatuses) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_waiting">
                                        <span class="badge bg-warning">Waiting</span>
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input status-filter" type="checkbox" value="in_meeting" 
                                           id="status_meeting" {{ in_array('in_meeting', $selectedStatuses) || empty($selectedStatuses) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_meeting">
                                        <span class="badge bg-success">In Meeting</span>
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input status-filter" type="checkbox" value="checked_out" 
                                           id="status_checked_out" {{ in_array('checked_out', $selectedStatuses) || empty($selectedStatuses) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_checked_out">
                                        <span class="badge bg-info">Checked Out</span>
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input status-filter" type="checkbox" value="cancelled" 
                                           id="status_cancelled" {{ in_array('cancelled', $selectedStatuses) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_cancelled">
                                        <span class="badge bg-danger">Cancelled</span>
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input status-filter" type="checkbox" value="scheduled" 
                                           id="status_scheduled" {{ in_array('scheduled', $selectedStatuses) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_scheduled">
                                        <span class="badge bg-secondary">Scheduled</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Office Holder</label>
                            <select class="form-select" name="office_holder_id">
                                <option value="">All Office Holders</option>
                                @foreach($officeHolders as $holder)
                                    <option value="{{ $holder->id }}" {{ request()->office_holder_id == $holder->id ? 'selected' : '' }}>
                                        {{ $holder->name }} ({{ $holder->department }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Visit Type</label>
                            <select class="form-select" name="visit_type">
                                <option value="">All Types</option>
                                <option value="official" {{ request()->visit_type == 'official' ? 'selected' : '' }}>Official</option>
                                <option value="personal" {{ request()->visit_type == 'personal' ? 'selected' : '' }}>Personal</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Time Range</label>
                            <div class="row g-2">
                                <div class="col">
                                    <input type="time" class="form-control" name="time_from" 
                                           value="{{ request()->time_from }}" placeholder="From">
                                </div>
                                <div class="col">
                                    <input type="time" class="form-control" name="time_to" 
                                           value="{{ request()->time_to }}" placeholder="To">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Search</label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" 
                                       value="{{ request()->search }}" placeholder="Search by name, phone, company, tag...">
                                <button class="btn btn-outline-secondary" type="button" onclick="clearFilters()">
                                    <i class="fas fa-times"></i>
                                </button>
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search me-2"></i> Apply
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <input type="hidden" name="status" id="statusInput" value="{{ request()->status }}">
                </form>
            </div>
        </div>

        <!-- Visitors Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i> Visitors List
                    <span class="badge bg-primary ms-2">{{ $visitors->total() }}</span>
                </h5>
                <div>
                    <small class="text-muted me-3">
                        Showing {{ $visitors->firstItem() }} to {{ $visitors->lastItem() }} of {{ $visitors->total() }}
                    </small>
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
                                <th>Duration</th>
                                <th>Visit Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($visitors as $visitor)
                            <tr class="
                                @if($visitor->status === 'cancelled') table-danger 
                                @elseif($visitor->status === 'waiting' && $visitor->waiting_time_minutes > 30) table-warning
                                @elseif($visitor->status === 'in_meeting') table-success
                                @elseif($visitor->status === 'checked_out') table-info
                                @endif
                            ">
                                <td>
                                    <div class="d-flex align-items-start">
                                        @if($visitor->live_image_path)
                                            <img src="{{ Storage::url($visitor->live_image_path) }}" 
                                                 alt="{{ $visitor->full_name }}" 
                                                 class="rounded-circle me-3" 
                                                 width="40" height="40"
                                                 onerror="this.style.display='none'">
                                        @endif
                                        <div>
                                            <strong>{{ $visitor->full_name }}</strong>
                                            <div class="small text-muted">
                                                {{ $visitor->company }}
                                            </div>
                                            <div class="small">
                                                <span class="badge bg-light text-dark">{{ $visitor->visitor_code }}</span>
                                                <span class="badge bg-secondary">{{ $visitor->visitor_tag_number }}</span>
                                            </div>
                                            <small class="text-muted">{{ $visitor->phone }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $visitor->officeHolder->name ?? 'N/A' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $visitor->officeHolder->department ?? '' }}</small>
                                </td>
                                <td>
                                    @if($visitor->check_in_time)
                                        {{ $visitor->check_in_time->format('h:i A') }}
                                        <br>
                                        <small class="text-muted">
                                            {{ $visitor->checkInBy->name ?? 'System' }}
                                        </small>
                                    @else
                                        <span class="text-muted">Not checked in</span>
                                        <br>
                                        <small class="text-info">
                                            Scheduled: {{ $visitor->scheduled_time ? $visitor->scheduled_time->format('h:i A') : 'N/A' }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    {!! $visitor->status_badge !!}
                                    @if($visitor->status === 'waiting')
                                        @php
                                            $currentWaitMinutes = $visitor->check_in_time 
                                                ? \Carbon\Carbon::now()->diffInMinutes($visitor->check_in_time) 
                                                : 0;
                                        @endphp
                                        @if($currentWaitMinutes > 30)
                                            <br>
                                            <small class="text-danger">
                                                <i class="fas fa-exclamation-triangle"></i> {{ $visitor->getCurrentWaitingTime() }}
                                            </small>
                                        @endif
                                    @elseif($visitor->status === 'in_meeting')
                                        <br>
                                        <small class="text-success">
                                            <i class="fas fa-clock"></i> {{ $visitor->getCurrentMeetingDuration() }}
                                        </small>
                                    @elseif($visitor->status === 'checked_out' && $visitor->check_out_time)
                                        <br>
                                        <small class="text-muted">
                                            Out: {{ $visitor->check_out_time->format('h:i A') }}
                                        </small>
                                    @endif
                                </td>
                               <td>
                                    @if($visitor->status === 'checked_out')
                                        @if($visitor->duration_minutes)
                                            <strong>{{ $visitor->duration }}</strong>
                                        @else
                                            @php
                                                $calculatedDuration = $visitor->getCurrentDuration();
                                            @endphp
                                            <strong>{{ $calculatedDuration }}</strong>
                                        @endif
                                    @elseif(in_array($visitor->status, ['waiting', 'in_meeting', 'checked_in']))
                                        <span class="text-primary">
                                            {{ $visitor->getCurrentDuration() }}
                                        </span>
                                        <br>
                                        <small class="text-muted">In progress</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    {!! $visitor->visit_type_badge !!}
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
                                        
                                        <!-- Checkout Button -->
                                        @if(in_array($visitor->status, ['waiting', 'in_meeting', 'checked_in']))
                                            <button type="button" class="btn btn-outline-warning"
                                                    onclick="checkoutVisitor({{ $visitor->id }}, '{{ route('receptionist.visitor.checkout', $visitor->id) }}')"
                                                    title="Checkout Visitor">
                                                <i class="fas fa-sign-out-alt"></i>
                                            </button>
                                        @endif
                                        
                                        <!-- Cancel Button -->
                                        @if(!in_array($visitor->status, ['checked_out', 'cancelled']))
                                            <button type="button" class="btn btn-outline-danger"
                                                    onclick="cancelVisit({{ $visitor->id }}, '{{ route('receptionist.visitor.cancel', $visitor->id) }}')"
                                                    title="Cancel Visit">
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
                <div class="d-flex justify-content-center mt-4">
                    {{ $visitors->withQueryString()->links() }}
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-day fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No visitors found for today</h5>
                    <p class="text-muted mb-4">
                        {{ request()->hasAny(['status', 'office_holder_id', 'search', 'visit_type', 'time_from', 'time_to']) 
                            ? 'Try changing your filters' 
                            : 'No visitors have been checked in or scheduled for today' }}
                    </p>
                    <a href="{{ route('receptionist.checkin') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i> Check-in First Visitor
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-file-export me-2"></i>
                    Export Today's Visitors
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Export all visitors from today ({{ $todayFormatted }}) to a CSV file.</p>
                
                @if(request()->hasAny(['status', 'office_holder_id']))
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Current filters will be applied to the exported data.
                    </div>
                @endif
                
                <div class="mb-3">
                    <label class="form-label">Export Format</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exportFormat" id="formatCsv" value="csv" checked>
                        <label class="form-check-label" for="formatCsv">
                            <i class="fas fa-file-csv me-2"></i> CSV (Comma Separated Values)
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="{{ route('receptionist.today-visitors.export', request()->query()) }}" 
                   class="btn btn-success" id="exportButton">
                    <i class="fas fa-download me-2"></i> Export Now
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table-success {
        background-color: rgba(39, 174, 96, 0.1);
    }
    
    .table-warning {
        background-color: rgba(243, 156, 18, 0.1);
    }
    
    .table-info {
        background-color: rgba(52, 152, 219, 0.1);
    }
    
    .table-danger {
        background-color: rgba(231, 76, 60, 0.1);
    }
    
    .stat-card {
        text-align: center;
        padding: 15px;
        margin-bottom: 0;
        transition: transform 0.2s;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
    }
    
    .stat-icon {
        font-size: 1.8rem;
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
    
    .form-check-inline {
        margin-right: 0.5rem;
    }
    
    .form-check-input:checked + .form-check-label .badge {
        box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.5);
    }
</style>
@endpush

@push('scripts')
<script>
    // Handle status filter checkboxes
    $(document).ready(function() {
        // Update hidden input when checkboxes change
        $('.status-filter').change(function() {
            updateStatusFilter();
        });
        
        // Auto-submit form when certain filters change
        $('select[name="office_holder_id"], select[name="visit_type"], input[name="time_from"], input[name="time_to"]').change(function() {
            updateStatusFilter();
            $('#filterForm').submit();
        });
    });
    
    function updateStatusFilter() {
        const selectedStatuses = [];
        $('.status-filter:checked').each(function() {
            selectedStatuses.push($(this).val());
        });
        $('#statusInput').val(selectedStatuses.join(','));
    }
    
    function clearFilters() {
        // Clear all form inputs
        $('#filterForm')[0].reset();
        $('#statusInput').val('');
        $('.status-filter').prop('checked', false);
        
        // Check default statuses
        $('#status_waiting, #status_meeting, #status_checked_out').prop('checked', true);
        updateStatusFilter();
        
        // Submit form
        $('#filterForm').submit();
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
    
    // Update export button with current filters
    $(document).ready(function() {
        $('#exportButton').on('click', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            $('#exportModal').modal('hide');
            
            // Show loading indicator
            const originalText = $('#exportButton').html();
            $('#exportButton').html('<i class="fas fa-spinner fa-spin me-2"></i>Preparing...');
            $('#exportButton').prop('disabled', true);
            
            // Redirect to export URL
            window.location.href = url;
            
            // Reset button after a delay
            setTimeout(() => {
                $('#exportButton').html(originalText);
                $('#exportButton').prop('disabled', false);
            }, 3000);
        });
    });
</script>
@endpush