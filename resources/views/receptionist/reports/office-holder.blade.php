@extends('layouts.app')

@section('title', 'Office Holder Report - VMS')

@section('page-title', 'Office Holder Report')
@section('page-description', 'Office holder performance and visitor statistics from ' . $startDate->format("M d, Y") . ' to ' .  $endDate->format("M d, Y") )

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
                    <i class="fas fa-user-tie"></i>
                </div>
                <h2 class="stat-number">{{ number_format($officeHolders->count()) }}</h2>
                <p class="stat-label text-white">Office Holders</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-success text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h2 class="stat-number">{{ number_format($totalVisitors) }}</h2>
                <p class="stat-label text-white">Total Visitors</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-info text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h2 class="stat-number">{{ number_format($avgVisitorsPerHolder, 1) }}</h2>
                <p class="stat-label text-white">Avg Visitors/Holder</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                @if($topHolder)
                    <h2 class="stat-number">{{ number_format(max(0, $topHolder->avg_waiting_time), 1) }}m</h2>
                    <p class="stat-label text-white">Top Holder Avg Wait</p>
                @else
                    <h2 class="stat-number">N/A</h2>
                    <p class="stat-label text-white">No data</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Top Office Holders Table -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-trophy me-2"></i> Office Holder Rankings
                </h5>
            </div>
            <div class="card-body">
                @if($officeHolders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>Office Holder</th>
                                <th>Department</th>
                                <th>Visitor Count</th>
                                <th>Avg Waiting Time</th>
                                <th>Avg Duration</th>
                                <th>Distribution</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($officeHolders as $index => $holder)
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
                                    <strong>{{ $holder->name }}</strong>
                                    @if($holder->appointment)
                                    <br>
                                    <small class="text-muted">{{ $holder->appointment }}</small>
                                    @endif
                                </td>
                                <td>{{ $holder->department }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-primary me-2">{{ $holder->total_visitors }}</span>
                                        <small class="text-muted">
                                            {{ number_format(($holder->total_visitors / $totalVisitors) * 100, 1) }}%
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ number_format($holder->avg_waiting_time, 1) }}m</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ number_format($holder->avg_duration, 1) }}m</span>
                                </td>
                                <td width="200">
                                    <div class="progress" style="height: 20px;">
                                        @php
                                            $percentage = $totalVisitors > 0 ? ($holder->total_visitors / $totalVisitors) * 100 : 0;
                                            $waiting = $holder->status_distribution->get('waiting', 0);
                                            $in_meeting = $holder->status_distribution->get('in_meeting', 0);
                                            $checked_out = $holder->status_distribution->get('checked_out', 0);
                                            $total = $holder->total_visitors;
                                            
                                            if($total > 0) {
                                                $waitingWidth = ($waiting / $total) * 100;
                                                $meetingWidth = ($in_meeting / $total) * 100;
                                                $checkedOutWidth = ($checked_out / $total) * 100;
                                            } else {
                                                $waitingWidth = $meetingWidth = $checkedOutWidth = 0;
                                            }
                                        @endphp
                                        <div class="progress-bar bg-warning" style="width: {{ $waitingWidth }}%"
                                             data-bs-toggle="tooltip" title="Waiting: {{ $waiting }}"></div>
                                        <div class="progress-bar bg-success" style="width: {{ $meetingWidth }}%"
                                             data-bs-toggle="tooltip" title="In Meeting: {{ $in_meeting }}"></div>
                                        <div class="progress-bar bg-info" style="width: {{ $checkedOutWidth }}%"
                                             data-bs-toggle="tooltip" title="Checked Out: {{ $checked_out }}"></div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-user-tie fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No office holder data available</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Department Statistics -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-building me-2"></i> Department Statistics
                </h5>
            </div>
            <div class="card-body">
                @if($departmentStats->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Department</th>
                                <th>Office Holders</th>
                                <th>Total Visitors</th>
                                <th>Avg Visitors/Holder</th>
                                <th>Avg Waiting Time</th>
                                <th>Avg Duration</th>
                                <th>Performance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($departmentStats as $dept => $stats)
                            <tr>
                                <td>
                                    <strong>{{ $dept ?: 'No Department' }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $stats['count'] }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $stats['total_visitors'] }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ number_format($stats['total_visitors'] / max($stats['count'], 1), 1) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-warning">
                                        {{ number_format($stats['avg_waiting_time'], 1) }}m
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ number_format($stats['avg_duration'], 1) }}m
                                    </span>
                                </td>
                                <td width="150">
                                    @php
                                        $avgVisitors = $stats['total_visitors'] / max($stats['count'], 1);
                                        $performancePercentage = $avgVisitorsPerHolder > 0 ? 
                                            ($avgVisitors / $avgVisitorsPerHolder) * 100 : 0;
                                    @endphp
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar 
                                            @if($performancePercentage >= 120) bg-success
                                            @elseif($performancePercentage >= 80) bg-info
                                            @else bg-warning
                                            @endif"
                                             style="width: {{ min($performancePercentage, 100) }}%"
                                             data-bs-toggle="tooltip" 
                                             title="{{ number_format($performancePercentage, 1) }}% of average">
                                            {{ number_format($avgVisitors, 1) }}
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
                    <i class="fas fa-building fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No department data available</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Top Office Holders Monthly Trend -->
@if(count($topHoldersMonthly) > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i> Top Office Holders - Monthly Trend
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="monthlyTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Top Holder Details -->
@if($topHolder)
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-crown me-2 text-warning"></i> Top Office Holder Details: {{ $topHolder->name }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="text-muted mb-2">Total Visitors</h6>
                                <h2 class="text-primary">{{ $topHolder->total_visitors }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 text-center mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="text-muted mb-2">Avg Waiting Time</h6>
                                <h2 class="text-warning">{{ number_format($topHolder->avg_waiting_time, 1) }}m</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 text-center mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="text-muted mb-2">Avg Duration</h6>
                                <h2 class="text-success">{{ number_format($topHolder->avg_duration, 1) }}m</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 text-center mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="text-muted mb-2">Market Share</h6>
                                <h2 class="text-info">
                                    {{ number_format(($topHolder->total_visitors / $totalVisitors) * 100, 1) }}%
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Status Distribution -->
                <div class="row mt-3">
                    <div class="col-md-6">
                        <h6>Status Distribution</h6>
                        @if($topHolder->status_distribution->count() > 0)
                        <div class="row">
                            @foreach($topHolder->status_distribution as $status => $count)
                            <div class="col-6 mb-2">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                                    <div>
                                        <span class="badge bg-primary">{{ $count }}</span>
                                        <small class="text-muted ms-2">
                                            {{ number_format(($count / $topHolder->total_visitors) * 100, 1) }}%
                                        </small>
                                    </div>
                                </div>
                                <div class="progress" style="height: 5px;">
                                    <div class="progress-bar 
                                        @if($status == 'waiting') bg-warning
                                        @elseif($status == 'in_meeting') bg-success
                                        @elseif($status == 'checked_out') bg-info
                                        @else bg-secondary
                                        @endif"
                                         style="width: {{ ($count / $topHolder->total_visitors) * 100 }}%">
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    
                    <!-- Visit Type Distribution -->
                    <div class="col-md-6">
                        <h6>Visit Type Distribution</h6>
                        @if($topHolder->visit_type_distribution->count() > 0)
                        <div class="row">
                            @foreach($topHolder->visit_type_distribution as $type => $count)
                            <div class="col-6 mb-2">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">{{ ucfirst($type) }}</span>
                                    <div>
                                        <span class="badge bg-info">{{ $count }}</span>
                                        <small class="text-muted ms-2">
                                            {{ number_format(($count / $topHolder->total_visitors) * 100, 1) }}%
                                        </small>
                                    </div>
                                </div>
                                <div class="progress" style="height: 5px;">
                                    <div class="progress-bar 
                                        @if($type == 'official') bg-primary
                                        @else bg-info
                                        @endif"
                                         style="width: {{ ($count / $topHolder->total_visitors) * 100 }}%">
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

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
                <form id="dateRangeForm" method="GET" action="{{ route('receptionist.reports.office-holder') }}">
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
    
    .progress-bar {
        min-width: 15px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();

        // Monthly Trend Chart
        @if(count($topHoldersMonthly) > 0)
        const trendCtx = document.getElementById('monthlyTrendChart').getContext('2d');
        
        // Get labels (months)
        const firstHolder = Object.values(@json($topHoldersMonthly))[0];
        const labels = Object.keys(firstHolder);
        
        // Create datasets
        const datasets = [];
        const colors = ['#3498db', '#2ecc71', '#e74c3c', '#f39c12', '#9b59b6'];
        let colorIndex = 0;
        
        for (const [holderName, monthlyData] of Object.entries(@json($topHoldersMonthly))) {
            const data = Object.values(monthlyData);
            datasets.push({
                label: holderName,
                data: data,
                borderColor: colors[colorIndex % colors.length],
                backgroundColor: colors[colorIndex % colors.length] + '20',
                tension: 0.3,
                fill: false
            });
            colorIndex++;
        }
        
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: datasets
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
                        position: 'top'
                    }
                }
            }
        });
        @endif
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
        reportType.value = 'Office Holder Report';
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