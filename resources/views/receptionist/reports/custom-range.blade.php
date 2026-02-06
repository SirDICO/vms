@extends('layouts.app')

@section('title', 'Custom Date Range Report - VMS')

@section('page-title', 'Custom Date Range Report')
@section('page-description', 'Detailed visitor report from ' . $startDate->format("M d, Y") . ' to ' . $endDate->format("M d, Y") )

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
                <p class="stat-label">Total Visitors</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-info text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <h2 class="stat-number">{{ number_format($avgVisitorsPerDay, 1) }}</h2>
                <p class="stat-label">Avg/Day</p>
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
                <p class="stat-label">Avg Duration</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-business-time"></i>
                </div>
                <h2 class="stat-number">{{ number_format($totalDuration / 60, 1) }}h</h2>
                <p class="stat-label">Total Meeting Time</p>
            </div>
        </div>
    </div>
</div>

<!-- Date Range Summary -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i> Daily Visitor Trend
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="dailyTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Distribution Charts -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i> Status Distribution
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="statusChart"></canvas>
                </div>
                <div class="mt-3">
                    @foreach($statusDistribution as $status => $count)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                        <div>
                            <span class="badge bg-primary">{{ $count }}</span>
                            <small class="text-muted ms-2">
                                {{ number_format(($count / $totalVisitors) * 100, 1) }}%
                            </small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-tags me-2"></i> Visit Type Distribution
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="visitTypeChart"></canvas>
                </div>
                <div class="mt-3">
                    @foreach($visitTypeDistribution as $type => $count)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">{{ ucfirst($type) }}</span>
                        <div>
                            <span class="badge bg-info">{{ $count }}</span>
                            <small class="text-muted ms-2">
                                {{ number_format(($count / $totalVisitors) * 100, 1) }}%
                            </small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Top Office Holders -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user-tie me-2"></i> Top Office Holders (By Visitor Count)
                </h5>
            </div>
            <div class="card-body">
                @if($topOfficeHolders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Office Holder</th>
                                <th>Department</th>
                                <th>Visitor Count</th>
                                <th>Percentage</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topOfficeHolders as $holder)
                            <tr>
                                <td>
                                    <strong>{{ $holder['name'] }}</strong>
                                </td>
                                <td>{{ $holder['department'] }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $holder['count'] }}</span>
                                </td>
                                <td>
                                    {{ number_format(($holder['count'] / $totalVisitors) * 100, 1) }}%
                                </td>
                                <td>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-primary" 
                                             style="width: {{ ($holder['count'] / $totalVisitors) * 100 }}%"></div>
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

<!-- Busiest Days -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-check me-2"></i> Busiest Days
                </h5>
            </div>
            <div class="card-body">
                @if($busiestDays->count() > 0)
                <div class="row">
                    @foreach($busiestDays as $day)
                    <div class="col-md-4 col-6 mb-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="text-muted mb-2">
                                    {{ \Carbon\Carbon::parse($day->date)->format('D, M d') }}
                                </h6>
                                <h3 class="text-primary">{{ $day->count }}</h3>
                                <small class="text-muted">Visitors</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No day data available</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Visitor List -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i> Visitor Details
                    <span class="badge bg-primary ms-2">{{ $visitors->count() }}</span>
                </h5>
                <div>
                    <small class="text-muted">
                        {{ $startDate->format('M d, Y') }} - {{ $endDate->format('M d, Y') }}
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
                                <th>Date</th>
                                <th>To See</th>
                                <th>Check-in Time</th>
                                <th>Status</th>
                                <th>Duration</th>
                                <th>Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($visitors as $visitor)
                            <tr>
                                <td>
                                    <strong>{{ $visitor->full_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $visitor->company }}</small>
                                </td>
                                <td>{{ $visitor->check_in_time->format('M d, Y') }}</td>
                                <td>{{ $visitor->officeHolder->name ?? 'N/A' }}</td>
                                <td>
                                    {{ $visitor->check_in_time->format('h:i A') }}
                                </td>
                                <td>{!! $visitor->status_badge !!}</td>
                                <td>
                                    @if($visitor->duration_minutes)
                                        {{ $visitor->duration }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>{!! $visitor->visit_type_badge !!}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No visitors found</h5>
                    <p class="text-muted mb-4">No visitors were checked in during this date range.</p>
                </div>
                @endif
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
                <form id="dateRangeForm" method="GET" action="{{ route('receptionist.reports.custom-range') }}">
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
                    <div class="alert alert-info">
                        <small><i class="fas fa-info-circle me-2"></i> Maximum date range is 365 days</small>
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
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
        // Daily Trend Chart - $dailyCounts is an ARRAY, not a Collection
        const dailyCtx = document.getElementById('dailyTrendChart').getContext('2d');
        const dailyLabels = {!! json_encode(array_keys($dailyCounts)) !!};
        const dailyData = {!! json_encode(array_values($dailyCounts)) !!};
        
        new Chart(dailyCtx, {
            type: 'line',
            data: {
                labels: dailyLabels.map(date => new Date(date).toLocaleDateString('en-US', { 
                    month: 'short', 
                    day: 'numeric' 
                })),
                datasets: [{
                    label: 'Visitors',
                    data: dailyData,
                    borderColor: 'rgb(52, 152, 219)',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Status Distribution Chart - $statusDistribution is a COLLECTION
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusLabels = {!! json_encode($statusDistribution->keys()->toArray()) !!};
        const statusData = {!! json_encode($statusDistribution->values()->toArray()) !!};
        const statusColors = ['#3498db', '#f39c12', '#2ecc71', '#95a5a6', '#e74c3c'];
        
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: statusLabels.map(label => label.charAt(0).toUpperCase() + label.slice(1).replace('_', ' ')),
                datasets: [{
                    data: statusData,
                    backgroundColor: statusColors,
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

        // Visit Type Chart - $visitTypeDistribution is a COLLECTION
        const typeCtx = document.getElementById('visitTypeChart').getContext('2d');
        const typeLabels = {!! json_encode($visitTypeDistribution->keys()->toArray()) !!};
        const typeData = {!! json_encode($visitTypeDistribution->values()->toArray()) !!};
        
        new Chart(typeCtx, {
            type: 'pie',
            data: {
                labels: typeLabels.map(label => label.charAt(0).toUpperCase() + label.slice(1)),
                datasets: [{
                    data: typeData,
                    backgroundColor: ['#3498db', '#1abc9c'],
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
    });
</script>
@endpush