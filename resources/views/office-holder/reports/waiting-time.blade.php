@extends('layouts.app')

@section('title', 'Waiting Time Report - VMS')

@section('page-title', 'Waiting Time Analysis')
@section('page-description', 'Detailed analysis of visitor waiting times')

@section('content')
<div class="row">
    <!-- Filters Card -->
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Report Filters</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('office-holder.reports.waiting-time') }}">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="date_from" class="form-label">From Date</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" 
                                   value="{{ request('date_from', date('Y-m-01')) }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="date_to" class="form-label">To Date</label>
                            <input type="date" class="form-control" id="date_to" name="date_to"
                                   value="{{ request('date_to', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <div class="d-flex gap-2 w-100">
                                <a href="{{ route('office-holder.reports.waiting-time') }}" 
                                   class="btn btn-outline-secondary flex-grow-1">Clear Filters</a>
                                <button type="submit" class="btn btn-primary flex-grow-1">Generate Report</button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="show_long_waits" name="show_long_waits" value="1" 
                                       {{ request('show_long_waits') ? 'checked' : '' }}>
                                <label class="form-check-label" for="show_long_waits">
                                    Show Long Waits Only (>30 mins)
                                </label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="exclude_scheduled" name="exclude_scheduled" value="1"
                                       {{ request('exclude_scheduled') ? 'checked' : '' }}>
                                <label class="form-check-label" for="exclude_scheduled">
                                    Exclude Scheduled Appointments
                                </label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="group_by_visitor" name="group_by_visitor" value="1"
                                       {{ request('group_by_visitor') ? 'checked' : '' }}>
                                <label class="form-check-label" for="group_by_visitor">
                                    Group by Visitor
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Summary Statistics -->
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <div class="stat-icon mb-2">
                    <i class="fas fa-users fa-2x"></i>
                </div>
                <h3 class="mb-1">{{ $totalVisits }}</h3>
                <p class="mb-0">Total Visits</p>
                <small class="opacity-75">With wait times</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <div class="stat-icon mb-2">
                    <i class="fas fa-clock fa-2x"></i>
                </div>
                <h3 class="mb-1">{{ $avgWaitingTime ? round($avgWaitingTime) . ' min' : 'N/A' }}</h3>
                <p class="mb-0">Average Wait</p>
                <small class="opacity-75">Across all visits</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <div class="stat-icon mb-2">
                    <i class="fas fa-hourglass-end fa-2x"></i>
                </div>
                <h3 class="mb-1">{{ $maxWaitingTime ? round($maxWaitingTime) . ' min' : 'N/A' }}</h3>
                <p class="mb-0">Longest Wait</p>
                <small class="opacity-75">Maximum recorded</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <div class="stat-icon mb-2">
                    <i class="fas fa-hourglass-start fa-2x"></i>
                </div>
                <h3 class="mb-1">{{ $minWaitingTime ? round($minWaitingTime) . ' min' : 'N/A' }}</h3>
                <p class="mb-0">Shortest Wait</p>
                <small class="opacity-75">Minimum recorded</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Waiting Time Distribution -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Waiting Time Distribution</h5>
            </div>
            <div class="card-body">
                <div class="row text-center mb-4">
                    <div class="col-3">
                        <div class="card bg-light border-0">
                            <div class="card-body py-2">
                                <h4 class="text-primary">{{ $lessThan15 }}</h4>
                                <small class="text-muted">≤ 15 min</small>
                                @if($totalVisits > 0)
                                <div class="mt-1">
                                    <small class="text-primary">
                                        {{ round(($lessThan15 / $totalVisits) * 100) }}%
                                    </small>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card bg-light border-0">
                            <div class="card-body py-2">
                                <h4 class="text-success">{{ $between15and30 }}</h4>
                                <small class="text-muted">16-30 min</small>
                                @if($totalVisits > 0)
                                <div class="mt-1">
                                    <small class="text-success">
                                        {{ round(($between15and30 / $totalVisits) * 100) }}%
                                    </small>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card bg-light border-0">
                            <div class="card-body py-2">
                                <h4 class="text-warning">{{ $between31and60 }}</h4>
                                <small class="text-muted">31-60 min</small>
                                @if($totalVisits > 0)
                                <div class="mt-1">
                                    <small class="text-warning">
                                        {{ round(($between31and60 / $totalVisits) * 100) }}%
                                    </small>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="card bg-light border-0">
                            <div class="card-body py-2">
                                <h4 class="text-danger">{{ $moreThan60 }}</h4>
                                <small class="text-muted">> 60 min</small>
                                @if($totalVisits > 0)
                                <div class="mt-1">
                                    <small class="text-danger">
                                        {{ round(($moreThan60 / $totalVisits) * 100) }}%
                                    </small>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Distribution Chart -->
                <div class="distribution-chart">
                    @php
                        $categories = [
                            ['label' => '≤ 15 min', 'count' => $lessThan15, 'color' => '#3498db'],
                            ['label' => '16-30 min', 'count' => $between15and30, 'color' => '#2ecc71'],
                            ['label' => '31-60 min', 'count' => $between31and60, 'color' => '#f39c12'],
                            ['label' => '> 60 min', 'count' => $moreThan60, 'color' => '#e74c3c'],
                        ];
                        $maxCount = max($lessThan15, $between15and30, $between31and60, $moreThan60) ?: 1;
                    @endphp
                    
                    @foreach($categories as $category)
                        <div class="distribution-item mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span>{{ $category['label'] }}</span>
                                <span class="fw-bold">{{ $category['count'] }} 
                                    <small class="text-muted">
                                        ({{ $totalVisits > 0 ? round(($category['count'] / $totalVisits) * 100) : 0 }}%)
                                    </small>
                                </span>
                            </div>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar" 
                                     role="progressbar" 
                                     style="width: {{ $maxCount > 0 ? ($category['count'] / $maxCount) * 100 : 0 }}%; background-color: {{ $category['color'] }}"
                                     aria-valuenow="{{ $category['count'] }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="{{ $maxCount }}">
                                    {{ $category['count'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    
    <!-- Average Wait by Day -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">Average Wait by Day of Week</h5>
            </div>
            <div class="card-body">
                @if($avgWaitByDay->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Day</th>
                                <th>Avg Wait (min)</th>
                                <th width="70%">Trend</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $maxAvgWait = $avgWaitByDay->max('avg_wait') ?: 1;
                            @endphp
                            @foreach($avgWaitByDay as $dayData)
                            @php
                                $percentage = ($dayData->avg_wait / $maxAvgWait) * 100;
                                $colorClass = $dayData->avg_wait > 30 ? 'danger' : 
                                            ($dayData->avg_wait > 15 ? 'warning' : 'success');
                            @endphp
                            <tr>
                                <td>{{ $dayData->day }}</td>
                                <td>
                                    <span class="badge bg-{{ $colorClass }}">
                                        {{ round($dayData->avg_wait) }} min
                                    </span>
                                </td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-{{ $colorClass }}" role="progressbar" 
                                             style="width: {{ $percentage }}%">
                                            {{ round($dayData->avg_wait) }} min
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
                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No daily wait time data available.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Average Wait by Hour -->
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Average Wait by Hour of Day</h5>
            </div>
            <div class="card-body">
                @if($avgWaitByHour->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Hour</th>
                                <th>Avg Wait (min)</th>
                                <th width="80%">Trend</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $hourlyMax = $avgWaitByHour->max('avg_wait') ?: 1;
                            @endphp
                            @foreach($avgWaitByHour as $hourData)
                            @if($hourData->hour !== null)
                            @php
                                $percentage = ($hourData->avg_wait / $hourlyMax) * 100;
                                $colorClass = $hourData->avg_wait > 30 ? 'danger' : 
                                            ($hourData->avg_wait > 15 ? 'warning' : 'success');
                            @endphp
                            <tr>
                                <td>{{ sprintf('%02d:00', $hourData->hour) }}</td>
                                <td>
                                    <span class="badge bg-{{ $colorClass }}">
                                        {{ round($hourData->avg_wait) }} min
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 20px;">
                                            <div class="progress-bar bg-{{ $colorClass }}" role="progressbar" 
                                                 style="width: {{ $percentage }}%">
                                                {{ round($hourData->avg_wait) }} min
                                            </div>
                                        </div>
                                        <small class="text-muted">
                                            @if($hourData->avg_wait > 30)
                                                <i class="fas fa-exclamation-triangle text-danger"></i> Long wait
                                            @elseif($hourData->avg_wait > 15)
                                                <i class="fas fa-clock text-warning"></i> Moderate wait
                                            @else
                                                <i class="fas fa-check-circle text-success"></i> Good
                                            @endif
                                        </small>
                                    </div>
                                </td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No hourly wait time data available.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Longest Waits -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Longest Waiting Times</h5>
        <span class="badge bg-warning">{{ $longestWaits->count() }} records</span>
    </div>
    <div class="card-body">
        @if($longestWaits->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Visitor</th>
                        <th>Company</th>
                        <th>Visit Date</th>
                        <th>Check-in Time</th>
                        <th>Meeting Start</th>
                        <th>Waiting Time</th>
                        <th>Status</th>
                        <th>Visit Type</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($longestWaits as $index => $visitor)
                    @php
                        $waitTime = $visitor->waiting_time_minutes;
                        $waitClass = $waitTime > 60 ? 'danger' : 
                                    ($waitTime > 30 ? 'warning' : 
                                    ($waitTime > 15 ? 'info' : 'success'));
                        $formattedWait = $visitor->waiting_time;
                    @endphp
                    <tr class="{{ $waitTime > 30 ? 'table-warning' : '' }}">
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $visitor->full_name }}</strong>
                            <br>
                            <small class="text-muted">{{ $visitor->phone }}</small>
                        </td>
                        <td>{{ $visitor->company ?? 'N/A' }}</td>
                        <td>
                            {{ $visitor->created_at->format('M d, Y') }}
                        </td>
                        <td>
                            @if($visitor->check_in_time)
                                {{ $visitor->check_in_time->format('h:i A') }}
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            @if($visitor->meeting_start_time)
                                {{ $visitor->meeting_start_time->format('h:i A') }}
                            @else
                                <span class="text-muted">Not started</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $waitClass }} p-2">
                                <i class="fas fa-clock me-1"></i>
                                {{ $formattedWait }}
                            </span>
                            <br>
                            <small class="text-muted">({{ $waitTime }} minutes)</small>
                        </td>
                        <td>{!! $visitor->status_badge !!}</td>
                        <td>{!! $visitor->visit_type_badge !!}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-hourglass-half fa-3x text-muted mb-3"></i>
            <p class="text-muted">No waiting time records available.</p>
        </div>
        @endif
    </div>
</div>

<!-- Waiting Time Insights -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i> Waiting Time Insights & Recommendations</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="card bg-light border-0 h-100">
                    <div class="card-body">
                        <h6><i class="fas fa-chart-line text-primary me-2"></i> Performance Analysis</h6>
                        <ul class="mb-0">
                            <li>
                                <strong>Average Wait Time:</strong> 
                                <span class="{{ $avgWaitingTime > 30 ? 'text-danger' : ($avgWaitingTime > 15 ? 'text-warning' : 'text-success') }}">
                                    {{ $avgWaitingTime ? round($avgWaitingTime) : 0 }} minutes
                                </span>
                            </li>
                            <li>
                                <strong>Longest Wait Recorded:</strong> 
                                <span class="{{ $maxWaitingTime > 60 ? 'text-danger' : 'text-warning' }}">
                                    {{ $maxWaitingTime ? round($maxWaitingTime) : 0 }} minutes
                                </span>
                            </li>
                            <li>
                                <strong>Visitors waiting ≤ 15 min:</strong> 
                                <span class="{{ $totalVisits > 0 && ($lessThan15/$totalVisits*100) > 80 ? 'text-success' : 'text-warning' }}">
                                    {{ $totalVisits > 0 ? round(($lessThan15 / $totalVisits) * 100) : 0 }}%
                                </span>
                            </li>
                            <li>
                                <strong>Visitors waiting > 30 min:</strong> 
                                @php
                                    $longWaitPercentage = $totalVisits > 0 ? (($between31and60 + $moreThan60) / $totalVisits) * 100 : 0;
                                @endphp
                                <span class="{{ $longWaitPercentage > 20 ? 'text-danger' : 'text-success' }}">
                                    {{ round($longWaitPercentage) }}%
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card bg-light border-0 h-100">
                    <div class="card-body">
                        <h6><i class="fas fa-tasks text-success me-2"></i> Recommendations</h6>
                        <ul class="mb-0">
                            @if($avgWaitingTime > 30)
                            <li><i class="fas fa-exclamation-circle text-danger me-1"></i> High average wait time - consider scheduling adjustments</li>
                            @endif
                            
                            @if($maxWaitingTime > 60)
                            <li><i class="fas fa-user-clock text-warning me-1"></i> Address extreme wait cases (>60 minutes)</li>
                            @endif
                            
                            @if($avgWaitByHour->where('avg_wait', '>', 30)->count() > 0)
                            <li><i class="fas fa-clock text-info me-1"></i> Reduce waiting during peak hours with high wait times</li>
                            @endif
                            
                            @if($avgWaitByDay->where('avg_wait', '>', 30)->count() > 0)
                            <li><i class="fas fa-calendar-alt text-primary me-1"></i> Review scheduling on busy days with long waits</li>
                            @endif
                            
                            <li><i class="fas fa-bell text-success me-1"></i> Implement visitor notifications for delays</li>
                            <li><i class="fas fa-calendar-check text-info me-1"></i> Consider buffer times between meetings</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Best Practices -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h6><i class="fas fa-star text-warning me-2"></i> Best Practices for Reducing Wait Times</h6>
                        <div class="row">
                            <div class="col-md-3 text-center">
                                <div class="p-3">
                                    <i class="fas fa-calendar-plus fa-2x text-primary mb-2"></i>
                                    <h6 class="mb-1">Schedule Buffer</h6>
                                    <small class="text-muted">Add 5-10 minutes between meetings</small>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="p-3">
                                    <i class="fas fa-bell fa-2x text-success mb-2"></i>
                                    <h6 class="mb-1">Notifications</h6>
                                    <small class="text-muted">Alert visitors of delays</small>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="p-3">
                                    <i class="fas fa-user-check fa-2x text-info mb-2"></i>
                                    <h6 class="mb-1">Quick Check-ins</h6>
                                    <small class="text-muted">Streamline visitor check-in process</small>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="p-3">
                                    <i class="fas fa-chart-bar fa-2x text-warning mb-2"></i>
                                    <h6 class="mb-1">Monitor Trends</h6>
                                    <small class="text-muted">Regularly review wait time reports</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Export Options -->
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Export Options</h5>
        <div class="btn-group">
            <button type="button" class="btn btn-sm btn-outline-success" onclick="exportReport('csv')">
                <i class="fas fa-file-csv me-1"></i> Export CSV
            </button>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="printReport()">
                <i class="fas fa-print me-1"></i> Print Report
            </button>
        </div>
    </div>
</div>

<script>
function exportReport(format) {
    let url = window.location.href;
    if (url.includes('?')) {
        url += '&export=' + format;
    } else {
        url += '?export=' + format;
    }
    window.open(url, '_blank');
}

function printReport() {
    window.print();
}

// Add interactive features
$(document).ready(function() {
    // Highlight rows with long wait times
    $('tbody tr').each(function() {
        const waitTimeText = $(this).find('.badge').text();
        const waitMatch = waitTimeText.match(/(\d+)\s*min/);
        if (waitMatch) {
            const minutes = parseInt(waitMatch[1]);
            if (minutes > 30) {
                $(this).addClass('table-warning');
            }
            if (minutes > 60) {
                $(this).addClass('table-danger');
            }
        }
    });
    
    // Add hover effects
    $('tbody tr').hover(
        function() {
            $(this).addClass('hover-row');
        },
        function() {
            $(this).removeClass('hover-row');
        }
    );
    
    // Auto-refresh data every 5 minutes
    setInterval(function() {
        if (confirm('Refresh wait time data?')) {
            window.location.reload();
        }
    }, 300000); // 5 minutes
});
</script>

<style>
.stat-icon {
    height: 50px;
    width: 50px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.distribution-item .progress {
    border-radius: 10px;
    overflow: hidden;
}

.distribution-item .progress-bar {
    border-radius: 10px;
    font-size: 0.85rem;
    font-weight: bold;
}

.card.bg-light.border-0 {
    transition: transform 0.2s ease;
}

.card.bg-light.border-0:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.hover-row {
    background-color: rgba(0,123,255,0.05) !important;
    cursor: pointer;
}

.table-warning {
    background-color: rgba(255,193,7,0.1) !important;
}

.table-danger {
    background-color: rgba(220,53,69,0.1) !important;
}

.badge.p-2 {
    padding: 0.5rem 0.75rem !important;
}

@media print {
    .card-header, .card-footer, .btn, .form-control, .alert, .btn-group {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
        margin-bottom: 10px !important;
    }
    
    .table {
        font-size: 11px;
    }
    
    .stat-icon {
        display: none !important;
    }
}
</style>
@endsection