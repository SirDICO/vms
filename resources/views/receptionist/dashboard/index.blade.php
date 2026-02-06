@extends('layouts.app')

@section('title', 'Reception Dashboard - VMS')

@section('page-title', 'Reception Dashboard')
@section('page-description', 'Visitor management and front desk operations')

@section('header-actions')
    <a href="{{ route('receptionist.checkin') }}" class="btn btn-primary">
        <i class="fas fa-user-plus me-2"></i> Check-in Visitor
    </a>
@endsection

@section('content')
<div class="row">
    <!-- Quick Stats -->
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-user-clock"></i>
                </div>
                <h2 class="stat-number">{{ $waitingVisitors }}</h2>
                <p class="stat-label">Waiting Now</p>
                @if($waitingVisitors > 0)
                <div class="mt-2">
                    <small>{{ $longWaitVisitors }} waiting >30 mins</small>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-success text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h2 class="stat-number">{{ $todayVisitors }}</h2>
                <p class="stat-label">Today's Total</p>
                <div class="mt-2">
                    <small>{{ $checkedInVisitors }} currently in</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <h2 class="stat-number">{{ $scheduledToday }}</h2>
                <p class="stat-label">Scheduled Today</p>
                <div class="mt-2">
                    <small>{{ $pendingScheduled }} pending</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-info text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h2 class="stat-number">{{ $availableTags }}</h2>
                <p class="stat-label">Tags Available</p>
                <div class="mt-2">
                    <small>{{ $usedTags }} used today</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Quick Check-in Form (Collapsed) -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Check-in</h5>
            </div>
            <div class="card-body">
                <form id="quickCheckinForm" action="" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number *</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="to_see_user_id" class="form-label">To See *</label>
                        <select class="form-select" id="to_see_user_id" name="to_see_user_id" required>
                            <option value="">Select Office Holder</option>
                            @foreach($officeHolders as $holder)
                            <option value="{{ $holder->id }}">{{ $holder->full_title }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="purpose" class="form-label">Purpose *</label>
                        <textarea class="form-control" id="purpose" name="purpose" rows="2" required></textarea>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i> Quick Check-in
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Office Holders Availability -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Office Holders Status</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @foreach($officeHolders as $holder)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $holder->name }}</strong>
                            <br>
                            <small class="text-muted">{{ $holder->department }}</small>
                        </div>
                        <div class="text-end">
                            <small class="d-block">{{ $holder->visitors_today }} visitors</small>
                            @if($holder->has_waiting)
                                <span class="badge bg-warning">Waiting</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    
    <!-- Currently Waiting Visitors -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Currently Waiting Visitors</h5>
                <span class="badge bg-warning">{{ $waitingVisitors }} waiting</span>
            </div>
            <div class="card-body">
                @if($waitingVisitorsList->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Visitor</th>
                                <th>To See</th>
                                <th>Check-in Time</th>
                                <th>Waiting Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($waitingVisitorsList as $visitor)
                            <tr class="{{ $visitor->waiting_time_minutes > 30 ? 'table-warning' : '' }}">
                                <td>
                                    <strong>{{ $visitor->full_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $visitor->company }}</small>
                                </td>
                                <td>{{ $visitor->officeHolder->name ?? 'N/A' }}</td>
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
                                                <i class="fas fa-exclamation-triangle"></i> Long wait
                                            </small>
                                        @endif
                                    @else
                                        <span class="text-muted">Calculating...</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-info" 
                                                onclick="notifyOfficeHolder({{ $visitor->id }}, '{{ route('receptionist.visitor.notify', $visitor->id) }}')"
                                                title="Notify Office Holder">
                                            <i class="fas fa-bell"></i>
                                        </button>
                                        <a href="{{ route('receptionist.visitor.show', $visitor->id) }}" 
                                           class="btn btn-outline-primary"
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger"
                                                onclick="cancelVisit({{ $visitor->id }}, '{{ route('receptionist.visitor.cancel', $visitor->id) }}')"
                                                title="Cancel Visit">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-success"
                                                onclick="startMeeting({{ $visitor->id }}, '{{ route('receptionist.visitor.start-meeting', $visitor->id) }}')"
                                                title="Start Meeting">
                                            <i class="fas fa-handshake"></i>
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
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No visitors are currently waiting.</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Today's Visitor Timeline -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Today's Visitor Timeline</h5>
            </div>
            <div class="card-body">
                <div id="visitorTimeline" style="height: 250px;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    $(document).ready(function() {
        // Visitor Timeline Chart
        const timelineCtx = document.getElementById('visitorTimeline').getContext('2d');
        const timelineChart = new Chart(timelineCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($timelineHours) !!},
                datasets: [{
                    label: 'Visitors Checked-in',
                    data: {!! json_encode($timelineData) !!},
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        
        // Auto-refresh waiting list every 30 seconds
        setInterval(function() {
            updateWaitingList();
        }, 30000);
        
        // Auto-complete for visitor names
        const nameCache = {};
        $('#full_name').on('input', function() {
            const name = $(this).val();
            if (name.length < 2) return;
            
            if (nameCache[name]) {
                populateForm(nameCache[name]);
                return;
            }
            
            $.ajax({
                url: '',
                method: 'GET',
                data: { q: name },
                success: function(data) {
                    if (data.length > 0) {
                        nameCache[name] = data[0];
                        populateForm(data[0]);
                    }
                }
            });
        });
        
        function populateForm(visitor) {
            $('#phone').val(visitor.phone);
            $('#company').val(visitor.company);
        }
        
        function updateWaitingList() {
            $.ajax({
                url: '{{ route("receptionist.waiting-list") }}',
                method: 'GET',
                success: function(data) {
                    // Update the waiting list table
                    console.log('Updated waiting list:', data);
                    
                    // Update waiting count badge
                    $('.card-header .badge').text(data.count + ' waiting');
                    
                    // Show notification if new visitors
                    if (data.count > {{ $waitingVisitors }}) {
                        showNotification('New Visitor', 'A new visitor is waiting');
                    }
                }
            });
        }
        
        
        // Quick check-in form submission
        $('#quickCheckinForm').submit(function(e) {
            const submitBtn = $(this).find('button[type="submit"]');
            submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Processing...');
            submitBtn.prop('disabled', true);
            
            // Allow form to submit normally
        });
    });
</script>

<style>
    .table-warning {
        background-color: rgba(255, 193, 7, 0.1);
    }
    
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    
    #visitorTimeline {
        width: 100%;
    }
</style>
{{-- Add this at the end of your receptionist/dashboard/index.blade.php file, before @endsection --}}

@if(session('success') && session('visitor_code'))
<!-- Check-in Success Modal -->
<div class="modal fade" id="checkinSuccessModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle me-2"></i>
                    Check-in Successful!
                </h5>
            </div>
            <div class="modal-body text-center py-4">
                <div class="success-icon mb-3">
                    <i class="fas fa-user-check fa-5x text-success"></i>
                </div>
                
                <h4 class="mb-3">Visitor Successfully Checked In!</h4>
                
                <div class="visitor-tag-display p-4 bg-light rounded mb-3">
                    <div class="mb-2">
                        <small class="text-muted">Visitor Code</small>
                        <h3 class="mb-0 font-monospace">{{ session('visitor_code') }}</h3>
                    </div>
                    <div class="border-top pt-2 mt-2">
                        <small class="text-muted">Tag Number</small>
                        <h2 class="mb-0 text-primary font-monospace">{{ session('tag_number') }}</h2>
                    </div>
                </div>
                
                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    <small>Please give the visitor their tag and direct them to the waiting area.</small>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i> Close
                </button>
                <div>
                    <button type="button" class="btn btn-success me-2" onclick="printVisitorTag()">
                        <i class="fas fa-print me-2"></i> Print Tag
                    </button>
                    <a href="{{ route('receptionist.checkin') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i> Check-in Another
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@push('styles')
<style>
    .visitor-tag-display {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .success-icon {
        animation: scaleIn 0.5s ease-out;
    }
    
    @keyframes scaleIn {
        from {
            transform: scale(0);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Auto-show modal on page load if success message exists
    $(document).ready(function() {
        @if(session('success') && session('visitor_code'))
            $('#checkinSuccessModal').modal('show');
        @endif
    });
    
    function printVisitorTag() {
        const visitorCode = '{{ session('visitor_code') }}';
        const tagNumber = '{{ session('tag_number') }}';
        const currentDate = '{{ now()->format('M d, Y') }}';
        const currentTime = '{{ now()->format('h:i A') }}';
        
        // Create print window
        const printWindow = window.open('', '_blank', 'width=600,height=400');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Visitor Tag - ${tagNumber}</title>
                <style>
                    * {
                        margin: 0;
                        padding: 0;
                        box-sizing: border-box;
                    }
                    body {
                        font-family: Arial, sans-serif;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        min-height: 100vh;
                        background: white;
                    }
                    .tag {
                        border: 4px solid #000;
                        padding: 30px;
                        text-align: center;
                        width: 450px;
                        background: white;
                    }
                    .tag-title {
                        font-size: 28px;
                        font-weight: bold;
                        margin-bottom: 20px;
                        border-bottom: 3px solid #000;
                        padding-bottom: 15px;
                        text-transform: uppercase;
                    }
                    .tag-number {
                        font-size: 52px;
                        font-weight: bold;
                        margin: 25px 0;
                        font-family: 'Courier New', monospace;
                        background: #f0f0f0;
                        padding: 15px;
                        border: 2px solid #333;
                    }
                    .visitor-code {
                        font-size: 20px;
                        margin-top: 20px;
                        padding-top: 20px;
                        border-top: 3px solid #000;
                        font-family: 'Courier New', monospace;
                    }
                    .date-time {
                        font-size: 14px;
                        margin-top: 15px;
                        color: #666;
                    }
                    .instructions {
                        margin-top: 25px;
                        font-size: 13px;
                        color: #666;
                        line-height: 1.6;
                        padding: 15px;
                        background: #f9f9f9;
                        border-radius: 5px;
                    }
                    .logo {
                        font-size: 16px;
                        font-weight: bold;
                        margin-bottom: 15px;
                        color: #2c3e50;
                    }
                    @media print {
                        body { 
                            margin: 0; 
                            background: white;
                        }
                        .tag { 
                            border: 4px solid #000;
                            page-break-after: avoid;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="tag">
                    <div class="logo">VISITOR MANAGEMENT SYSTEM</div>
                    <div class="tag-title">VISITOR TAG</div>
                    <div class="tag-number">${tagNumber}</div>
                    <div class="visitor-code">Code: ${visitorCode}</div>
                    <div class="date-time">
                        <strong>${currentDate}</strong> at <strong>${currentTime}</strong>
                    </div>
                    <div class="instructions">
                        â€¢ Please wear this tag visibly at all times<br>
                        â€¢ Return to reception when leaving<br>
                        â€¢ Follow security protocols
                    </div>
                </div>
            </body>
            </html>
        `);
        
        printWindow.document.close();
        
        // Wait for content to load then print
        setTimeout(() => {
            printWindow.print();
        }, 300);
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
        
        
        
        function showNotification(title, message) {
            if (!("Notification" in window)) return;
            
            if (Notification.permission === "granted") {
                new Notification(title, { body: message, icon: '/favicon.ico' });
            } else if (Notification.permission !== "denied") {
                Notification.requestPermission().then(permission => {
                    if (permission === "granted") {
                        new Notification(title, { body: message, icon: '/favicon.ico' });
                    }
                });
            }
        }
</script>
@endpush
@endsection