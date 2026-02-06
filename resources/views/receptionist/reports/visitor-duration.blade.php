@extends('layouts.app')

@section('title', 'Visitor Duration Report - VMS')

@section('page-title', 'Visitor Duration Analysis Report')
@section('page-description', 'Meeting duration patterns and analysis from ' . $startDate->format("M d, Y") . ' to ' . $endDate->format("M d, Y") )

@section('header-actions')
    <div class="d-flex">
        <a href="{{ route('receptionist.reports.index') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-2"></i> Back to Reports
        </a>
        <button type="button" class="btn btn-success me-2" onclick="exportReport()">
            <i class="fas fa-file-export me-2"></i> Export
        </button>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#dateRangeModal">
            <i class="fas fa-calendar-alt me-2"></i> Change Date Range
        </button>
    </div>
@endsection

@section('content')
<div class="row">
    <!-- Summary Cards -->
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h2 class="stat-number">{{ number_format($totalVisitors) }}</h2>
                <p class="stat-label">Visitors with Duration</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-success text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h2 class="stat-number">{{ number_format($avgDuration, 1) }}m</h2>
                <p class="stat-label">Average Duration</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-info text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-hourglass-start"></i>
                </div>
                <h2 class="stat-number">{{ number_format($minDuration, 1) }}m</h2>
                <p class="stat-label">Shortest</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-hourglass-end"></i>
                </div>
                <h2 class="stat-number">{{ number_format($maxDuration, 1) }}m</h2>
                <p class="stat-label">Longest</p>
            </div>
        </div>
    </div>
</div>

<!-- Duration Distribution -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i> Duration Categories
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="durationChart"></canvas>
                </div>
                <div class="row mt-3 text-center">
                    <div class="col-4">
                        <div class="card bg-light">
                            <div class="card-body py-2">
                                <h5 class="text-info mb-1">{{ $durationDistribution['short'] }}</h5>
                                <small class="text-muted">Short<br>(< 30 min)</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card bg-light">
                            <div class="card-body py-2">
                                <h5 class="text-primary mb-1">{{ $durationDistribution['medium'] }}</h5>
                                <small class="text-muted">Medium<br>(30-120 min)</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card bg-light">
                            <div class="card-body py-2">
                                <h5 class="text-warning mb-1">{{ $durationDistribution['long'] }}</h5>
                                <small class="text-muted">Long<br>(> 120 min)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i> Daily Average Duration Trend
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="dailyAverageChart"></canvas>
                </div>
                <div class="mt-3 text-center">
                    <div class="alert alert-info py-2 mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Total Meeting Time:</strong> {{ number_format($totalDurationHours, 1) }} hours
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Duration by Visit Type -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-tags me-2"></i> Duration by Visit Type
                </h5>
            </div>
            <div class="card-body">
                @if(count($durationByType) > 0)
                <div class="row">
                    @foreach($durationByType as $type => $data)
                    <div class="col-md-6 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0">
                                        <span class="badge {{ $type == 'official' ? 'bg-primary' : 'bg-info' }} me-2">
                                            {{ ucfirst($type) }}
                                        </span>
                                    </h6>
                                    <div>
                                        <span class="badge bg-secondary">{{ $data['count'] }} visits</span>
                                    </div>
                                </div>
                                
                                <div class="mb-2">
                                    <div class="d-flex justify-content-between small text-muted mb-1">
                                        <span>Average Duration</span>
                                        <span>{{ number_format($data['avg_duration'], 1) }} minutes</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar {{ $type == 'official' ? 'bg-primary' : 'bg-info' }}"
                                             style="width: {{ $maxDuration > 0 ? min(($data['avg_duration'] / $maxDuration) * 100, 100) : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-2">
                                    <div class="d-flex justify-content-between small text-muted mb-1">
                                        <span>Total Meeting Time</span>
                                        <span>{{ number_format($data['total_duration'] / 60, 1) }} hours</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar {{ $type == 'official' ? 'bg-success' : 'bg-secondary' }}"
                                             style="width: {{ $totalDurationHours > 0 ? min(($data['total_duration'] / $totalDurationHours) * 100, 100) : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-center mt-3">
                                    <small class="text-muted">
                                        {{ $totalVisitors > 0 ? number_format(($data['count'] / $totalVisitors) * 100, 1) : 0 }}% of total visits
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No visit type duration data available</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Top 10 Longest Visits -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-hourglass-end me-2 text-warning"></i> Top 10 Longest Visits
                </h5>
            </div>
            <div class="card-body">
                @if($longestVisits->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Visitor</th>
                                <th>Office Holder</th>
                                <th>Date</th>
                                <th>Duration</th>
                                <th>Type</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($longestVisits as $index => $visitor)
                            <tr>
                                <td>
                                    @if($index == 0)
                                    <span class="badge bg-warning">1st</span>
                                    @elseif($index == 1)
                                    <span class="badge bg-secondary">2nd</span>
                                    @elseif($index == 2)
                                    <span class="badge bg-danger">3rd</span>
                                    @else
                                    <span class="badge bg-light text-dark">#{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $visitor->full_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $visitor->company }}</small>
                                </td>
                                <td>{{ $visitor->officeHolder->name ?? 'N/A' }}</td>
                                <td>{{ $visitor->check_in_time->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge bg-warning">{{ $visitor->duration }}</span>
                                    <br>
                                    <small class="text-muted">{{ $visitor->duration_minutes }} minutes</small>
                                </td>
                                <td>{!! $visitor->visit_type_badge !!}</td>
                                <td>{!! $visitor->status_badge !!}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-hourglass-end fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No long visit data available</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Top 10 Shortest Visits -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-hourglass-start me-2 text-info"></i> Top 10 Shortest Completed Visits
                </h5>
                <small class="text-muted">(Excluding visits under 5 minutes)</small>
            </div>
            <div class="card-body">
                @if($shortestVisits->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Visitor</th>
                                <th>Office Holder</th>
                                <th>Date</th>
                                <th>Duration</th>
                                <th>Type</th>
                                <th>Purpose</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($shortestVisits as $index => $visitor)
                            <tr>
                                <td>
                                    @if($index == 0)
                                    <span class="badge bg-info">Shortest</span>
                                    @else
                                    <span class="badge bg-light text-dark">#{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $visitor->full_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $visitor->company }}</small>
                                </td>
                                <td>{{ $visitor->officeHolder->name ?? 'N/A' }}</td>
                                <td>{{ $visitor->check_in_time->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $visitor->duration }}</span>
                                    <br>
                                    <small class="text-muted">{{ $visitor->duration_minutes }} minutes</small>
                                </td>
                                <td>{!! $visitor->visit_type_badge !!}</td>
                                <td>
                                    <small>{{ Str::limit($visitor->purpose, 30) }}</small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-hourglass-start fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No short visit data available</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Office Holders with Longest Average Duration -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user-tie me-2"></i> Office Holders with Longest Average Meeting Duration (Top 10)
                </h5>
            </div>
            <div class="card-body">
                @if(count($durationByHolder) > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Office Holder</th>
                                <th>Department</th>
                                <th>Visit Count</th>
                                <th>Average Duration</th>
                                <th>Total Hours</th>
                                <th>Comparison</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($durationByHolder as $data)
                            <tr>
                                <td>
                                    <strong>{{ $data['name'] }}</strong>
                                </td>
                                <td>{{ $data['department'] }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $data['count'] }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning">{{ number_format($data['avg_duration'], 1) }}m</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ number_format($data['total_duration'] / 60, 1) }}h</span>
                                </td>
                                <td width="200">
                                    @php
                                        $percentage = ($data['avg_duration'] / $avgDuration) * 100;
                                        $barWidth = min($percentage, 200);
                                    @endphp
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar 
                                            @if($percentage > 120) bg-danger
                                            @elseif($percentage > 100) bg-warning
                                            @else bg-success
                                            @endif"
                                             style="width: {{ $barWidth }}%"
                                             data-bs-toggle="tooltip" 
                                             title="{{ number_format($percentage, 1) }}% of average">
                                            {{ number_format($percentage, 0) }}%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="alert alert-info mt-3">
                    <div class="d-flex">
                        <i class="fas fa-info-circle fa-2x me-3"></i>
                        <div>
                            <strong>Insight:</strong>
                            <p class="mb-0 small">
                                Office holders with average duration significantly above the overall average 
                                ({{ number_format($avgDuration, 1) }} minutes) may benefit from efficiency training 
                                or meeting structure guidelines.
                            </p>
                        </div>
                    </div>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-user-tie fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No office holder duration data available</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Duration Statistics Summary -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i> Duration Statistics Summary
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <i class="fas fa-balance-scale fa-3x text-primary mb-3"></i>
                                <h5>Duration Range</h5>
                                <p class="text-muted">
                                    {{ number_format($minDuration, 1) }} min to {{ number_format($maxDuration, 1) }} min
                                </p>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-primary" style="width: 100%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <i class="fas fa-clock fa-3x text-success mb-3"></i>
                                <h5>Efficiency Metric</h5>
                                <p class="text-muted">
                                    {{ number_format($totalDurationHours, 1) }} total meeting hours
                                </p>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-success" style="width: 75%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-3x text-info mb-3"></i>
                                <h5>Visitor Engagement</h5>
                                <p class="text-muted">
                                    {{ number_format($avgDuration, 1) }} min average per visitor
                                </p>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-info" 
                                         style="width: {{ $maxDuration > 0 ? ($avgDuration / $maxDuration) * 100 : 0 }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Date Range Modal -->
<div class="modal fade" id="dateRangeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Select Date Range
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="dateRangeForm" method="GET" action="{{ route('receptionist.reports.visitor-duration') }}">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" class="form-control" name="start_date" 
                                   value="{{ $startDate->format('Y-m-d') }}"
                                   max="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" class="form-control" name="end_date" 
                                   value="{{ $endDate->format('Y-m-d') }}"
                                   max="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitDateRangeForm()">
                    <i class="fas fa-search me-2"></i> Generate Report
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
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
    
    .duration-badge {
        font-size: 0.9rem;
        padding: 5px 10px;
        border-radius: 20px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();

        // Duration Distribution Chart
        const durationCtx = document.getElementById('durationChart').getContext('2d');
        new Chart(durationCtx, {
            type: 'doughnut',
            data: {
                labels: ['Short (< 30m)', 'Medium (30-120m)', 'Long (> 120m)'],
                datasets: [{
                    data: [
                        {{ $durationDistribution['short'] }},
                        {{ $durationDistribution['medium'] }},
                        {{ $durationDistribution['long'] }}
                    ],
                    backgroundColor: ['#17a2b8', '#007bff', '#ffc107'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });

        // Daily Average Chart
        const dailyCtx = document.getElementById('dailyAverageChart').getContext('2d');
        const dailyLabels = {!! json_encode(array_keys($dailyAverages)) !!};
        const dailyData = {!! json_encode(array_values($dailyAverages)) !!};
        
        new Chart(dailyCtx, {
            type: 'line',
            data: {
                labels: dailyLabels.map(date => new Date(date).toLocaleDateString('en-US', { 
                    month: 'short', 
                    day: 'numeric' 
                })),
                datasets: [{
                    label: 'Average Duration (minutes)',
                    data: dailyData,
                    borderColor: 'rgba(40, 167, 69, 1)',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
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
                        title: {
                            display: true,
                            text: 'Minutes'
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
    });
    
    function submitDateRangeForm() {
        $('#dateRangeForm').submit();
    }
    
    function exportReport() {
        if (!confirm('Export this report to CSV?')) return;
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("receptionist.reports.export") }}';
        form.style.display = 'none';
        
        const token = document.createElement('input');
        token.type = 'hidden';
        token.name = '_token';
        token.value = '{{ csrf_token() }}';
        form.appendChild(token);
        
        const reportType = document.createElement('input');
        reportType.type = 'hidden';
        reportType.name = 'report_type';
        reportType.value = 'Visitor Duration Report';
        form.appendChild(reportType);
        
        const format = document.createElement('input');
        format.type = 'hidden';
        format.name = 'format';
        format.value = 'csv';
        form.appendChild(format);
        
        const startDate = document.createElement('input');
        startDate.type = 'hidden';
        startDate.name = 'start_date';
        startDate.value = '{{ $startDate->format("Y-m-d") }}';
        form.appendChild(startDate);
        
        const endDate = document.createElement('input');
        endDate.type = 'hidden';
        endDate.name = 'end_date';
        endDate.value = '{{ $endDate->format("Y-m-d") }}';
        form.appendChild(endDate);
        
        document.body.appendChild(form);
        form.submit();
    }
</script>
@endpush