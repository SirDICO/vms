@extends('layouts.app')

@section('title', 'Productivity Report - VMS')

@section('page-title', 'Productivity Report')
@section('page-description', 'Analyze your meeting productivity and efficiency metrics')

@section('content')
<div class="row">
    <!-- Filters Card -->
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Report Filters</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('office-holder.reports.productivity') }}">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="date_from" class="form-label">From Date</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" 
                                   value="{{ request('date_from', $dateFrom) }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="date_to" class="form-label">To Date</label>
                            <input type="date" class="form-control" id="date_to" name="date_to"
                                   value="{{ request('date_to', $dateTo) }}">
                        </div>
                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <div class="d-flex gap-2 w-100">
                                <a href="{{ route('office-holder.reports.productivity') }}" 
                                   class="btn btn-outline-secondary flex-grow-1">Clear Filters</a>
                                <button type="submit" class="btn btn-primary flex-grow-1">Generate Report</button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="show_details" name="show_details" value="1" 
                                       {{ request('show_details') ? 'checked' : '' }}>
                                <label class="form-check-label" for="show_details">
                                    Show Detailed Data
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="export_charts" name="export_charts" value="1">
                                <label class="form-check-label" for="export_charts">
                                    Include Charts in Export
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
                    <i class="fas fa-calendar-check fa-2x"></i>
                </div>
                <h3 class="mb-1">{{ $dailyStats->sum('completed') ?? 0 }}</h3>
                <p class="mb-0">Completed Meetings</p>
                <small class="opacity-75">Selected period</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <div class="stat-icon mb-2">
                    <i class="fas fa-clock fa-2x"></i>
                </div>
                @php
                    $avgWait = $dailyStats->avg('avg_wait') ?? 0;
                @endphp
                <h3 class="mb-1">{{ $avgWait ? round($avgWait) . ' min' : 'N/A' }}</h3>
                <p class="mb-0">Avg Wait Time</p>
                <small class="opacity-75">Selected period</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <div class="stat-icon mb-2">
                    <i class="fas fa-chart-line fa-2x"></i>
                </div>
                @php
                    $avgDuration = $dailyStats->avg('avg_duration') ?? 0;
                @endphp
                <h3 class="mb-1">{{ $avgDuration ? round($avgDuration) . ' min' : 'N/A' }}</h3>
                <p class="mb-0">Avg Meeting Duration</p>
                <small class="opacity-75">Selected period</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <div class="stat-icon mb-2">
                    <i class="fas fa-users fa-2x"></i>
                </div>
                <h3 class="mb-1">{{ $dailyStats->sum('total_visitors') ?? 0 }}</h3>
                <p class="mb-0">Total Visitors</p>
                <small class="opacity-75">Selected period</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Daily Statistics -->
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daily Statistics</h5>
                <span class="badge bg-primary">{{ $dailyStats->count() }} days</span>
            </div>
            <div class="card-body">
                @if($dailyStats->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Total Visitors</th>
                                <th>Completed</th>
                                <th>Waiting</th>
                                <th>Cancelled</th>
                                <th>Avg Wait (min)</th>
                                <th>Avg Duration (min)</th>
                                <th>Efficiency</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dailyStats as $stat)
                            @php
                                $date = \Carbon\Carbon::parse($stat->date);
                                $completionRate = $stat->total_visitors > 0 ? ($stat->completed / $stat->total_visitors) * 100 : 0;
                                $efficiencyClass = $completionRate >= 80 ? 'bg-success' : ($completionRate >= 50 ? 'bg-warning' : 'bg-danger');
                            @endphp
                            <tr>
                                <td>{{ $date->format('M d, Y') }}</td>
                                <td>{{ $date->format('l') }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $stat->total_visitors }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $stat->completed }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning">{{ $stat->waiting }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-danger">{{ $stat->cancelled }}</span>
                                </td>
                                <td>
                                    @if($stat->avg_wait)
                                        <span class="badge {{ $stat->avg_wait > 30 ? 'bg-danger' : 'bg-primary' }}">
                                            {{ round($stat->avg_wait) }} min
                                        </span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($stat->avg_duration)
                                        <span class="badge bg-info">{{ round($stat->avg_duration) }} min</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar {{ $efficiencyClass }}" 
                                                 role="progressbar" 
                                                 style="width: {{ $completionRate }}%">
                                            </div>
                                        </div>
                                        <small>{{ round($completionRate) }}%</small>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        @if($dailyStats->count() > 5)
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="2">Totals/Averages</th>
                                <th>{{ $dailyStats->sum('total_visitors') }}</th>
                                <th>{{ $dailyStats->sum('completed') }}</th>
                                <th>{{ $dailyStats->sum('waiting') }}</th>
                                <th>{{ $dailyStats->sum('cancelled') }}</th>
                                <th>{{ round($dailyStats->avg('avg_wait')) }} min</th>
                                <th>{{ round($dailyStats->avg('avg_duration')) }} min</th>
                                <th>
                                    @php
                                        $totalCompletion = $dailyStats->sum('total_visitors') > 0 
                                            ? ($dailyStats->sum('completed') / $dailyStats->sum('total_visitors')) * 100 
                                            : 0;
                                    @endphp
                                    {{ round($totalCompletion) }}%
                                </th>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No daily statistics available for the selected period.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Weekly Statistics -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">Weekly Statistics</h5>
            </div>
            <div class="card-body">
                @if($weeklyStats->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Week</th>
                                <th>Year</th>
                                <th>Visitors</th>
                                <th>Completed</th>
                                <th>Completion %</th>
                                <th>Avg Wait</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($weeklyStats as $stat)
                            @php
                                $weekCompletion = $stat->total_visitors > 0 ? ($stat->completed / $stat->total_visitors) * 100 : 0;
                            @endphp
                            <tr>
                                <td>Week {{ $stat->week }}</td>
                                <td>{{ $stat->year }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $stat->total_visitors }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $stat->completed }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                            <div class="progress-bar {{ $weekCompletion >= 80 ? 'bg-success' : 'bg-warning' }}" 
                                                 role="progressbar" 
                                                 style="width: {{ $weekCompletion }}%">
                                            </div>
                                        </div>
                                        <small>{{ round($weekCompletion) }}%</small>
                                    </div>
                                </td>
                                <td>
                                    @if($stat->avg_wait)
                                        <span class="badge {{ $stat->avg_wait > 30 ? 'bg-danger' : 'bg-info' }}">
                                            {{ round($stat->avg_wait) }} min
                                        </span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-calendar-week fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No weekly statistics available.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Monthly Statistics -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">Monthly Statistics</h5>
            </div>
            <div class="card-body">
                @if($monthlyStats->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Visitors</th>
                                <th>Completed</th>
                                <th>Avg Wait</th>
                                <th>Avg Duration</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monthlyStats as $stat)
                            @php
                                $month = \Carbon\Carbon::parse($stat->month . '-01');
                                $completionRate = $stat->total_visitors > 0 ? ($stat->completed / $stat->total_visitors) * 100 : 0;
                            @endphp
                            <tr>
                                <td>{{ $month->format('M Y') }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-info me-2">{{ $stat->total_visitors }}</span>
                                        <div class="progress flex-grow-1" style="height: 6px;">
                                            <div class="progress-bar bg-info" role="progressbar" 
                                                 style="width: {{ min($stat->total_visitors / ($monthlyStats->max('total_visitors') ?: 1) * 100, 100) }}%">
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-success me-2">{{ $stat->completed }}</span>
                                        <small>({{ round($completionRate) }}%)</small>
                                    </div>
                                </td>
                                <td>
                                    @if($stat->avg_wait)
                                        <span class="badge {{ $stat->avg_wait > 30 ? 'bg-danger' : 'bg-primary' }}">
                                            {{ round($stat->avg_wait) }} min
                                        </span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($stat->avg_duration)
                                        <span class="badge bg-warning">{{ round($stat->avg_duration) }} min</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No monthly statistics available.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Busiest Days -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Busiest Days of Week</h5>
            </div>
            <div class="card-body">
                @if($busiestDays->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Day</th>
                                <th>Visitor Count</th>
                                <th width="60%">Distribution</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $maxDayCount = $busiestDays->max('count') ?: 1;
                            @endphp
                            @foreach($busiestDays as $day)
                            <tr>
                                <td>{{ $day->day }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $day->count }}</span>
                                </td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-primary" role="progressbar" 
                                             style="width: {{ ($day->count / $maxDayCount) * 100 }}%">
                                            {{ $day->count }}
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
                    <i class="fas fa-calendar-day fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No day statistics available.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Busiest Hours -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Busiest Hours of Day</h5>
            </div>
            <div class="card-body">
                @if($busiestHours->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Hour</th>
                                <th>Visitor Count</th>
                                <th width="60%">Distribution</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $maxHourCount = $busiestHours->max('count') ?: 1;
                            @endphp
                            @foreach($busiestHours as $hour)
                            @if($hour->hour !== null)
                            <tr>
                                <td>{{ sprintf('%02d:00', $hour->hour) }}</td>
                                <td>
                                    <span class="badge bg-success">{{ $hour->count }}</span>
                                </td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ ($hour->count / $maxHourCount) * 100 }}%">
                                            {{ $hour->count }}
                                        </div>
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
                    <p class="text-muted">No hour statistics available.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Productivity Insights -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i> Productivity Insights</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <div class="card bg-light border-0">
                    <div class="card-body text-center">
                        <i class="fas fa-tachometer-alt fa-2x text-primary mb-3"></i>
                        <h6>Efficiency Score</h6>
                        @php
                            $totalVisitors = $dailyStats->sum('total_visitors') ?: 1;
                            $completionRate = ($dailyStats->sum('completed') / $totalVisitors) * 100;
                            $avgWait = $dailyStats->avg('avg_wait') ?: 30;
                            $avgDuration = $dailyStats->avg('avg_duration') ?: 60;
                            
                            // Calculate efficiency score (0-100)
                            $efficiencyScore = min(100, max(0, 
                                ($completionRate * 0.4) + 
                                ((60 - min($avgWait, 60)) / 60 * 30) + 
                                ((120 - min($avgDuration, 120)) / 120 * 30)
                            ));
                            
                            $scoreClass = $efficiencyScore >= 80 ? 'text-success' : 
                                         ($efficiencyScore >= 60 ? 'text-warning' : 'text-danger');
                        @endphp
                        <h2 class="{{ $scoreClass }}">{{ round($efficiencyScore) }}/100</h2>
                        <small class="text-muted">Based on completion rates, wait times, and meeting durations</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card bg-light border-0">
                    <div class="card-body text-center">
                        <i class="fas fa-bullseye fa-2x text-success mb-3"></i>
                        <h6>Completion Rate</h6>
                        <h2 class="text-success">{{ round($completionRate) }}%</h2>
                        <div class="progress mt-2" style="height: 10px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: {{ $completionRate }}%">
                            </div>
                        </div>
                        <small class="text-muted">{{ $dailyStats->sum('completed') }} of {{ $totalVisitors }} meetings completed</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card bg-light border-0">
                    <div class="card-body text-center">
                        <i class="fas fa-rocket fa-2x text-info mb-3"></i>
                        <h6>Recommendations</h6>
                        <div class="text-start">
                            @if($avgWait > 30)
                            <small class="d-block mb-1"><i class="fas fa-exclamation-triangle text-warning me-1"></i> Reduce average wait time (currently {{ round($avgWait) }} min)</small>
                            @endif
                            @if($completionRate < 80)
                            <small class="d-block mb-1"><i class="fas fa-chart-line text-primary me-1"></i> Improve meeting completion rate</small>
                            @endif
                            @if($busiestDays->count() > 0 && $busiestDays->first()->count > 10)
                            <small class="d-block mb-1"><i class="fas fa-calendar text-success me-1"></i> Consider distributing meetings from busy days</small>
                            @endif
                            <small class="d-block"><i class="fas fa-check-circle text-success me-1"></i> Keep meetings focused and on schedule</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Export Options -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Export Options</h5>
        <div class="btn-group">
            <button type="button" class="btn btn-sm btn-outline-success" onclick="exportData('csv')">
                <i class="fas fa-file-csv me-1"></i> CSV
            </button>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="exportData('pdf')">
                <i class="fas fa-file-pdf me-1"></i> PDF
            </button>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="printReport()">
                <i class="fas fa-print me-1"></i> Print
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <div class="d-flex">
                <div class="me-3">
                    <i class="fas fa-info-circle fa-2x"></i>
                </div>
                <div>
                    <strong>About This Report</strong><br>
                    This productivity report analyzes your meeting efficiency based on completion rates, wait times, 
                    and meeting durations. Use the insights to optimize your schedule and improve visitor experience.
                    <br>
                    <small class="text-muted">Report period: {{ \Carbon\Carbon::parse($dateFrom)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($dateTo)->format('M d, Y') }}</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportData(format) {
    let url = window.location.href;
    if (url.includes('?')) {
        url += '&export=' + format;
    } else {
        url += '?export=' + format;
    }
    
    if (format === 'csv') {
        // For CSV, we'll use a form submission
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("office-holder.reports.export.visitor") }}';
        form.target = '_blank';
        
        // Add CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        // Add date range
        const dateFrom = document.createElement('input');
        dateFrom.type = 'hidden';
        dateFrom.name = 'date_from';
        dateFrom.value = '{{ $dateFrom }}';
        form.appendChild(dateFrom);
        
        const dateTo = document.createElement('input');
        dateTo.type = 'hidden';
        dateTo.name = 'date_to';
        dateTo.value = '{{ $dateTo }}';
        form.appendChild(dateTo);
        
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    } else {
        // For PDF, open in new window
        window.open(url, '_blank');
    }
}

function printReport() {
    window.print();
}

// Add some interactivity
$(document).ready(function() {
    // Highlight today's date in the table if present
    const today = new Date().toISOString().split('T')[0];
    $('td').each(function() {
        if ($(this).text().includes(today.replace(/-/g, '/'))) {
            $(this).closest('tr').addClass('table-info');
        }
    });
    
    // Add tooltips to efficiency scores
    $('[data-toggle="tooltip"]').tooltip();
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

.card.bg-light.border-0 {
    transition: transform 0.2s ease;
}

.card.bg-light.border-0:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.table tbody tr:hover {
    background-color: rgba(0,123,255,0.05);
}

.progress {
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar {
    border-radius: 10px;
}

@media print {
    .card-header, .card-footer, .btn, .form-control, .alert {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .table {
        font-size: 12px;
    }
}
</style>
@endsection