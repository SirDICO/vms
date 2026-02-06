@extends('layouts.app')

@section('title', 'Analytics Dashboard - VMS')

@section('page-title', 'Analytics Dashboard')
@section('page-description', 'Visitor statistics and insights')

@section('header-actions')
<div class="d-flex align-items-center gap-2">
    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#dateRangeModal">
        <i class="fas fa-calendar-alt me-1"></i> Date Range
    </button>
    <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#reportModal">
        <i class="fas fa-file-alt me-1"></i> Generate Report
    </button>
    <a href="{{ route('admin.analytics.export') }}" class="btn btn-success btn-sm">
        <i class="fas fa-download me-1"></i> Export Data
    </a>
</div>
@endsection

@section('content')
<!-- Date Range Modal -->
<div class="modal fade" id="dateRangeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Select Date Range</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="GET" action="{{ route('admin.analytics.index') }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Date From</label>
                        <input type="date" name="date_from" class="form-control" 
                               value="{{ $dateFrom->format('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date To</label>
                        <input type="date" name="date_to" class="form-control" 
                               value="{{ $dateTo->format('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quick Presets</label>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.analytics.index', ['date_from' => now()->subDays(7)->format('Y-m-d'), 'date_to' => now()->format('Y-m-d')]) }}" 
                               class="btn btn-outline-secondary btn-sm">Last 7 Days</a>
                            <a href="{{ route('admin.analytics.index', ['date_from' => now()->subDays(30)->format('Y-m-d'), 'date_to' => now()->format('Y-m-d')]) }}" 
                               class="btn btn-outline-secondary btn-sm">Last 30 Days</a>
                            <a href="{{ route('admin.analytics.index', ['date_from' => now()->startOfMonth()->format('Y-m-d'), 'date_to' => now()->format('Y-m-d')]) }}" 
                               class="btn btn-outline-secondary btn-sm">This Month</a>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Apply Date Range</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Report Modal -->
<div class="modal fade" id="reportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Generate Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="reportForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Report Type</label>
                        <select name="report_type" class="form-select" required>
                            <option value="daily">Daily Report</option>
                            <option value="weekly">Weekly Report</option>
                            <option value="monthly">Monthly Report</option>
                            <option value="yearly">Yearly Report</option>
                            <option value="custom">Custom Date Range</option>
                        </select>
                    </div>
                    <div id="customDateRange" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">Date From</label>
                            <input type="date" name="date_from" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date To</label>
                            <input type="date" name="date_to" class="form-control">
                        </div>
                    </div>
                    <div class="alert alert-info">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            Report will be generated and displayed on screen. You can then export it.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Generate Report</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Date Range Display -->
<div class="alert alert-primary">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-calendar me-2"></i>
            Showing analytics for 
            <strong>{{ $dateFrom->format('M d, Y') }}</strong> to 
            <strong>{{ $dateTo->format('M d, Y') }}</strong>
        </div>
        <button class="btn btn-sm btn-outline-primary" onclick="refreshAnalytics()">
            <i class="fas fa-sync-alt"></i> Refresh
        </button>
    </div>
</div>

<div class="row">
    <!-- Key Metrics -->
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h2 class="stat-number">{{ $totalVisitors }}</h2>
                <p class="stat-label text-light">Total Visitors</p>
                <small class="stat-subtext">{{ $checkedInVisitors }} checked in</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h2 class="stat-number">{{ $waitingVisitors }}</h2>
                <p class="stat-label text-light">Waiting</p>
                @if($waitingTimeStats && $waitingTimeStats->long_wait_count > 0)
                <small class="stat-subtext">{{ $waitingTimeStats->long_wait_count }} long waits</small>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-success text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h2 class="stat-number">{{ $meetingStats['total_meetings'] ?? 0 }}</h2>
                <p class="stat-label text-light">Meetings</p>
                @if($meetingStats['follow_up_count'] > 0)
                <small class="stat-subtext">{{ $meetingStats['follow_up_count'] }} follow-ups</small>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-info text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h2 class="stat-number">
                    @if($durationStats && $durationStats->average)
                        {{ round($durationStats->average) }}m
                    @else
                        N/A
                    @endif
                </h2>
                <p class="stat-label text-light">Avg Duration</p>
                <small class="opacity-75">Avg wait: 
                    @if($waitingTimeStats && $waitingTimeStats->average)
                        {{ round($waitingTimeStats->average) }}m
                    @else
                        N/A
                    @endif
                </small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Visitor Trends Chart -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Visitor Trends</h5>
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-secondary active" onclick="changeChartType('line')">
                        <i class="fas fa-chart-line"></i>
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="changeChartType('bar')">
                        <i class="fas fa-chart-bar"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="visitorTrendsChart" height="250"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Status Distribution -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Status Distribution</h5>
            </div>
            <div class="card-body">
                <canvas id="statusDistributionChart" height="250"></canvas>
                <div class="mt-3">
                    @foreach($statusDistribution as $status)
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ ucfirst(str_replace('_', ' ', $status->status)) }}</span>
                        <span>{{ $status->count }} ({{ $status->percentage }}%)</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Peak Hours -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Peak Hours</h5>
            </div>
            <div class="card-body">
                @if($peakHours->count() > 0)
                <canvas id="peakHoursChart" height="200"></canvas>
                <div class="mt-3">
                    <h6>Busiest Time: 
                        @if($peakHours->first())
                            {{ $peakHours->first()['label'] }} 
                            ({{ $peakHours->first()['count'] }} visitors)
                        @endif
                    </h6>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No check-in data available for peak hours analysis.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Visit Types -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Visit Types</h5>
            </div>
            <div class="card-body">
                <canvas id="visitTypeChart" height="200"></canvas>
                <div class="mt-3">
                    @foreach($visitTypeStats as $type)
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ ucfirst($type->visit_type) }}</span>
                        <span>{{ $type->count }} ({{ $type->percentage }}%)</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top Office Holders -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Top Office Holders</h5>
                <span class="badge bg-primary">{{ $officeHolderStats->count() }}</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Office Holder</th>
                                <th>Visitors</th>
                                <th>Avg Duration</th>
                                <th>Avg Wait</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($officeHolderStats as $holder)
                            <tr>
                                <td>{{ Str::limit($holder->name, 20) }}</td>
                                <td>{{ $holder->visitor_count }}</td>
                                <td>
                                    @if($holder->avg_duration)
                                        {{ round($holder->avg_duration) }}m
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    @if($holder->avg_waiting_time)
                                        {{ round($holder->avg_waiting_time) }}m
                                    @else
                                        N/A
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Top Departments -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Top Departments</h5>
                <span class="badge bg-success">{{ $departmentStats->count() }}</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Department</th>
                                <th>Visitors</th>
                                <th>Avg Duration</th>
                                <th>Share</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalDeptVisitors = $departmentStats->sum('visitor_count');
                            @endphp
                            @foreach($departmentStats as $dept)
                            <tr>
                                <td>{{ Str::limit($dept->department, 25) }}</td>
                                <td>{{ $dept->visitor_count }}</td>
                                <td>
                                    @if($dept->avg_duration)
                                        {{ round($dept->avg_duration) }}m
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $percentage = $totalDeptVisitors > 0 
                                            ? round(($dept->visitor_count / $totalDeptVisitors) * 100, 1)
                                            : 0;
                                    @endphp
                                    {{ $percentage }}%
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top Frequent Visitors -->
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Frequent Visitors</h5>
                <span class="badge bg-info">{{ $topVisitors->count() }}</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Visitor</th>
                                <th>Company</th>
                                <th>Visits</th>
                                <th>Avg Duration</th>
                                <th>Last Visit</th>
                                <th>Contact</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topVisitors as $visitor)
                            <tr>
                                <td>
                                    <strong>{{ $visitor->full_name }}</strong>
                                </td>
                                <td>{{ $visitor->company ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $visitor->visit_count }}</span>
                                </td>
                                <td>
                                    @if($visitor->avg_duration)
                                        {{ round($visitor->avg_duration) }}m
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    {{ $visitor->last_visit ? Carbon\Carbon::parse($visitor->last_visit)->format('M d, Y') : 'N/A' }}
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $visitor->phone ?? 'N/A' }}
                                        @if($visitor->email)
                                            <br>{{ $visitor->email }}
                                        @endif
                                    </small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Statistics -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Duration Statistics</h5>
            </div>
            <div class="card-body">
                @if($durationStats && $durationStats->total > 0)
                <div class="row text-center">
                    <div class="col-4">
                        <div class="card bg-light">
                            <div class="card-body py-3">
                                <h3 class="text-primary mb-0">{{ round($durationStats->average) }}m</h3>
                                <small class="text-muted">Average</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card bg-light">
                            <div class="card-body py-3">
                                <h3 class="text-success mb-0">{{ $durationStats->minimum }}m</h3>
                                <small class="text-muted">Shortest</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card bg-light">
                            <div class="card-body py-3">
                                <h3 class="text-warning mb-0">{{ $durationStats->maximum }}m</h3>
                                <small class="text-muted">Longest</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Based on {{ $durationStats->total }} completed visits
                    </small>
                </div>
                @else
                <div class="text-center py-4">
                    <p class="text-muted">No duration data available.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Waiting Time Statistics</h5>
            </div>
            <div class="card-body">
                @if($waitingTimeStats && $waitingTimeStats->total > 0)
                <div class="row text-center">
                    <div class="col-4">
                        <div class="card bg-light">
                            <div class="card-body py-3">
                                <h3 class="text-primary mb-0">{{ round($waitingTimeStats->average) }}m</h3>
                                <small class="text-muted">Average Wait</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card bg-light">
                            <div class="card-body py-3">
                                <h3 class="text-success mb-0">{{ $waitingTimeStats->minimum }}m</h3>
                                <small class="text-muted">Shortest Wait</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card bg-light">
                            <div class="card-body py-3">
                                <h3 class="text-danger mb-0">{{ $waitingTimeStats->long_wait_count }}</h3>
                                <small class="text-muted">Long Waits (>30m)</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        {{ $waitingTimeStats->total }} visitors with waiting time recorded
                    </small>
                </div>
                @else
                <div class="text-center py-4">
                    <p class="text-muted">No waiting time data available.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Chart.js for charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
   // Initialize charts once on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Visitor Trends Chart
        const trendsCtx = document.getElementById('visitorTrendsChart');
        if (trendsCtx && !trendsCtx.chartInstance) {
            trendsCtx.chartInstance = new Chart(trendsCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json(collect($visitorTrends)->pluck('label')),
                    datasets: [{
                        label: 'Visitors',
                        data: @json(collect($visitorTrends)->pluck('count')),
                        borderColor: '#2c3e50',
                        backgroundColor: 'rgba(44, 62, 80, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    aspectRatio: 2.5,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Number of Visitors'
                            }
                        }
                    }
                }
            });
        }
        
        // Status Distribution Chart
        const statusCtx = document.getElementById('statusDistributionChart');
        if (statusCtx && !statusCtx.chartInstance) {
            statusCtx.chartInstance = new Chart(statusCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: @json(collect($statusDistribution)->pluck('status')->map(fn($s) => ucfirst(str_replace('_', ' ', $s)))),
                    datasets: [{
                        data: @json(collect($statusDistribution)->pluck('count')),
                        backgroundColor: [
                            '#3498db', '#f39c12', '#2c3e50', '#27ae60',
                            '#95a5a6', '#e74c3c', '#34495e'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    aspectRatio: 1.5,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }
        
        // Peak Hours Chart
        @if($peakHours->count() > 0)
        const peakCtx = document.getElementById('peakHoursChart');
        if (peakCtx && !peakCtx.chartInstance) {
            peakCtx.chartInstance = new Chart(peakCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json(collect($peakHours)->pluck('label')),
                    datasets: [{
                        label: 'Visitors',
                        data: @json(collect($peakHours)->pluck('count')),
                        backgroundColor: '#27ae60',
                        borderColor: '#219653',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    aspectRatio: 2,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Number of Visitors'
                            }
                        }
                    }
                }
            });
        }
        @endif
        
        // Visit Type Chart
        const visitTypeCtx = document.getElementById('visitTypeChart');
        if (visitTypeCtx && !visitTypeCtx.chartInstance) {
            visitTypeCtx.chartInstance = new Chart(visitTypeCtx.getContext('2d'), {
                type: 'pie',
                data: {
                    labels: @json(collect($visitTypeStats)->pluck('visit_type')->map(fn($t) => ucfirst($t))),
                    datasets: [{
                        data: @json(collect($visitTypeStats)->pluck('count')),
                        backgroundColor: ['#2c3e50', '#3498db']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    aspectRatio: 2,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }
    });

    // Function to change chart type
    function changeChartType(type) {
        const trendsCtx = document.getElementById('visitorTrendsChart');
        if (trendsCtx && trendsCtx.chartInstance) {
            trendsCtx.chartInstance.config.type = type;
            trendsCtx.chartInstance.update();
            
            // Update button states
            document.querySelectorAll('.btn-group .btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.closest('button').classList.add('active');
        }
    }

    // Handle report type change
    const reportTypeSelect = document.querySelector('select[name="report_type"]');
    if (reportTypeSelect) {
        reportTypeSelect.addEventListener('change', function(e) {
            const customRange = document.getElementById('customDateRange');
            if (customRange) {
                customRange.style.display = e.target.value === 'custom' ? 'block' : 'none';
            }
        });
    }

    // Handle report form submission
    const reportForm = document.getElementById('reportForm');
    if (reportForm) {
        reportForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';
            
            fetch('{{ route("admin.analytics.generate-report") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Report generated successfully! You can now view and export the data.');
                    console.log('Report Data:', data.data);
                    bootstrap.Modal.getInstance(document.getElementById('reportModal')).hide();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error generating report.');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }

    // Refresh analytics
    function refreshAnalytics() {
        // Use history API to avoid page jumping
        window.location.href = window.location.href.split('?')[0] + window.location.search;
    }
</script>

<style>
 .stat-card {
        border-radius: 10px;
        transition: transform 0.3s ease;
        height: 100%;
        min-height: 180px;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    
    .stat-icon {
        font-size: 2rem;
        opacity: 0.9;
        margin-bottom: 8px;
    }
    
    .stat-number {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 8px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }
    
    .stat-label {
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        margin-bottom: 8px;
    }
    
    .stat-subtext {
        font-size: 0.8rem;
        font-weight: 500;
        background: rgba(255, 255, 255, 0.25);
        padding: 5px 14px;
        border-radius: 15px;
        display: inline-block;
        margin-top: 5px;
    }
    
    .card {
        transition: transform 0.3s ease;
        overflow: hidden; /* Prevent content overflow */
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
    
    /* Chart containers with fixed heights */
    .card-body canvas {
        max-height: 400px;
    }
    
    /* Table containers with max height and scroll */
    .table-responsive {
        max-height: 400px;
        overflow-y: auto;
    }
    
    /* Prevent body overflow */
    body {
        overflow-x: hidden;
    }
    
    /* Fix modal overflow */
    .modal-body {
        max-height: 70vh;
        overflow-y: auto;
    }
</style>
@endsection