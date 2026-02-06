@extends('layouts.app')

@section('title', 'Peak Hours Report - VMS')

@section('page-title', 'Peak Hours Analysis Report')
@section('page-description', 'Visitor traffic patterns and peak hours analysis from ' .   $startDate->format("M d, Y") . ' to ' . $endDate->format("M d, Y") )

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
                    <i class="fas fa-chart-line"></i>
                </div>
                <h2 class="stat-number">{{ number_format($maxCount) }}</h2>
                <p class="stat-label">Peak Hour Count</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-success text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h2 class="stat-number">{{ implode(', ', $peakHourLabels) }}</h2>
                <p class="stat-label">Peak Hour(s)</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-info text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <h2 class="stat-number">{{ $busiestDay }}</h2>
                <p class="stat-label">Busiest Day</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h2 class="stat-number">{{ number_format($busiestDayCount) }}</h2>
                <p class="stat-label">Busiest Day Count</p>
            </div>
        </div>
    </div>
</div>

<!-- Hourly Visitor Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i> Visitor Traffic by Hour ({{ $startDate->format("M d") }} - {{ $endDate->format("M d, Y") }})
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="hourlyChart"></canvas>
                </div>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-2"></i>
                            Peak hours: <strong>{{ implode(', ', $peakHourLabels) }}</strong> with {{ $maxCount }} visitors
                        </small>
                    </div>
                    <div class="col-md-6 text-end">
                        <small class="text-muted">
                            Average per hour: <strong>{{ number_format($avgPerHour, 1) }}</strong> visitors
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daily Patterns -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-week me-2"></i> Daily Visitor Patterns
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="dailyPatternChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i> Day Analysis
                </h5>
                <div>
                    <span class="badge bg-success">Busiest: {{ $busiestDay }}</span>
                </div>
            </div>
            <div class="card-body">
                @php
                    $totalWeekVisitors = array_sum($dailyPatterns);
                    $daysData = [
                        'Monday' => ['color' => '#3498db', 'icon' => 'fas fa-calendar-day'],
                        'Tuesday' => ['color' => '#2ecc71', 'icon' => 'fas fa-calendar-day'],
                        'Wednesday' => ['color' => '#e74c3c', 'icon' => 'fas fa-calendar-day'],
                        'Thursday' => ['color' => '#f39c12', 'icon' => 'fas fa-calendar-day'],
                        'Friday' => ['color' => '#9b59b6', 'icon' => 'fas fa-calendar-day'],
                        'Saturday' => ['color' => '#1abc9c', 'icon' => 'fas fa-calendar-day'],
                        'Sunday' => ['color' => '#95a5a6', 'icon' => 'fas fa-calendar-day']
                    ];
                @endphp
                
                @foreach($daysData as $day => $dayInfo)
                @if(isset($dailyPatterns[$day]))
                <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="flex-shrink-0">
                            <i class="{{ $dayInfo['icon'] }} me-3" style="color: {{ $dayInfo['color'] }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <strong class="{{ $day == $busiestDay ? 'text-primary' : '' }}">
                                    {{ $day }}
                                    @if($day == $busiestDay)
                                    <i class="fas fa-crown text-warning ms-1"></i>
                                    @endif
                                </strong>
                                <div>
                                    <span class="badge bg-primary">{{ $dailyPatterns[$day] }}</span>
                                    <small class="text-muted ms-2">
                                        {{ number_format(($dailyPatterns[$day] / max($totalWeekVisitors, 1)) * 100, 1) }}%
                                    </small>
                                </div>
                            </div>
                            <div class="progress mt-1" style="height: 10px;">
                                <div class="progress-bar" 
                                     style="width: {{ ($dailyPatterns[$day] / max($totalWeekVisitors, 1)) * 100 }}%; 
                                            background-color: {{ $dayInfo['color'] }}"></div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                @endforeach
                
                <!-- Weekly Summary -->
                <div class="alert alert-info mt-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <i class="fas fa-chart-pie me-2"></i>
                            <strong>Weekly Total:</strong> {{ number_format($totalWeekVisitors) }} visitors
                        </div>
                        <div>
                            <strong>Daily Average:</strong> {{ number_format($totalWeekVisitors / count($dailyPatterns), 1) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Top Busiest Hours -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-trophy me-2"></i> Top 5 Busiest Hours
                </h5>
            </div>
            <div class="card-body">
                @if(count($topHours) > 0)
                <div class="row">
                    @foreach($topHours as $hour => $count)
                    <div class="col-md-12 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="hour-circle me-3">
                                            <span class="hour-text">{{ $hour }}</span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ $hour }} - {{ str_pad((intval(explode(':', $hour)[0]) + 1) % 24, 2, '0', STR_PAD_LEFT) }}:00</h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="progress flex-grow-1 me-3" style="height: 8px;">
                                                <div class="progress-bar bg-primary" 
                                                     style="width: {{ ($count / $maxCount) * 100 }}%"></div>
                                            </div>
                                            <div>
                                                <span class="badge bg-primary">{{ $count }}</span>
                                                <small class="text-muted ms-2">
                                                    {{ number_format(($count / $maxCount) * 100, 0) }}% of peak
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No hourly data available</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-bed me-2"></i> Quiet Hours (Below Average)
                </h5>
            </div>
            <div class="card-body">
                @if(count($quietHours) > 0)
                <div class="row">
                    @foreach(array_chunk($quietHours, 3) as $chunk)
                    <div class="col-12 mb-2">
                        <div class="d-flex justify-content-center">
                            @foreach($chunk as $hour)
                            <div class="quiet-hour-badge me-2 mb-2">
                                <span class="badge bg-info">{{ $hour }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="alert alert-success mt-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-lightbulb fa-2x me-3"></i>
                        <div>
                            <strong>Optimization Tip:</strong>
                            <p class="mb-0 small">
                                Consider scheduling non-urgent meetings during quiet hours to balance visitor traffic.
                                {{ count($quietHours) }} hours are below the average of {{ number_format($avgPerHour, 1) }} visitors/hour.
                            </p>
                        </div>
                    </div>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-bed fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">All hours are busy or at average</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Monthly Trend -->
@if(count($monthlyTrend) > 1)
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i> Monthly Visitor Trend
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="monthlyTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Insights and Recommendations -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-lightbulb me-2"></i> Insights & Recommendations
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card insight-card bg-light">
                            <div class="card-body">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-users text-primary fa-2x me-3"></i>
                                    </div>
                                    <div>
                                        <h6>Staff Allocation</h6>
                                        <p class="text-muted mb-0 small">
                                            Schedule more reception staff during peak hours 
                                            <strong>{{ implode(', ', $peakHourLabels) }}</strong>
                                            to handle increased visitor traffic.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card insight-card bg-light">
                            <div class="card-body">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-clock text-success fa-2x me-3"></i>
                                    </div>
                                    <div>
                                        <h6>Appointment Scheduling</h6>
                                        <p class="text-muted mb-0 small">
                                            Encourage visitors to schedule appointments during quiet hours
                                            to reduce waiting times during peak periods.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card insight-card bg-light">
                            <div class="card-body">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-chart-bar text-warning fa-2x me-3"></i>
                                    </div>
                                    <div>
                                        <h6>Capacity Planning</h6>
                                        <p class="text-muted mb-0 small">
                                            Plan for additional seating and waiting area capacity
                                            on <strong>{{ $busiestDay }}</strong> when visitor counts are highest.
                                        </p>
                                    </div>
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
                <form id="dateRangeForm" method="GET" action="{{ route('receptionist.reports.peak-hours') }}">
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
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.9;
    }
    
    .hour-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3498db, #2ecc71);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    .hour-text {
        font-size: 1.2rem;
    }
    
    .quiet-hour-badge .badge {
        font-size: 1rem;
        padding: 8px 15px;
    }
    
    .insight-card {
        transition: transform 0.3s, box-shadow 0.3s;
        height: 100%;
    }
    
    .insight-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
        // Hourly Chart
        const hourlyCtx = document.getElementById('hourlyChart').getContext('2d');
        const hourlyChart = new Chart(hourlyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($hourlyLabels) !!},
                datasets: [{
                    label: 'Visitor Count',
                    data: {!! json_encode($hourlyData) !!},
                    backgroundColor: function(context) {
                        const index = context.dataIndex;
                        const value = context.dataset.data[index];
                        return value === {{ $maxCount }} ? 
                            'rgba(231, 76, 60, 0.8)' : 
                            'rgba(52, 152, 219, 0.7)';
                    },
                    borderColor: function(context) {
                        const index = context.dataIndex;
                        const value = context.dataset.data[index];
                        return value === {{ $maxCount }} ? 
                            'rgba(231, 76, 60, 1)' : 
                            'rgba(52, 152, 219, 1)';
                    },
                    borderWidth: 1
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
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const value = context.raw;
                                const hour = context.label;
                                const isPeak = value === {{ $maxCount }};
                                return `${hour}: ${value} visitors ${isPeak ? '(PEAK)' : ''}`;
                            }
                        }
                    }
                }
            }
        });

        // Daily Pattern Chart
        const dailyCtx = document.getElementById('dailyPatternChart').getContext('2d');
        new Chart(dailyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($dailyPatterns)) !!},
                datasets: [{
                    label: 'Visitors',
                    data: {!! json_encode(array_values($dailyPatterns)) !!},
                    backgroundColor: function(context) {
                        const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        const index = context.dataIndex;
                        const day = days[index];
                        const colors = {
                            'Monday': '#3498db',
                            'Tuesday': '#2ecc71',
                            'Wednesday': '#e74c3c',
                            'Thursday': '#f39c12',
                            'Friday': '#9b59b6',
                            'Saturday': '#1abc9c',
                            'Sunday': '#95a5a6'
                        };
                        return colors[day] || '#3498db';
                    },
                    borderColor: function(context) {
                        const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        const index = context.dataIndex;
                        const day = days[index];
                        const colors = {
                            'Monday': '#2980b9',
                            'Tuesday': '#27ae60',
                            'Wednesday': '#c0392b',
                            'Thursday': '#d35400',
                            'Friday': '#8e44ad',
                            'Saturday': '#16a085',
                            'Sunday': '#7f8c8d'
                        };
                        return colors[day] || '#2980b9';
                    },
                    borderWidth: 1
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

        // Monthly Trend Chart
        @if(count($monthlyTrend) > 1)
        const monthlyCtx = document.getElementById('monthlyTrendChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_keys($monthlyTrend)) !!},
                datasets: [{
                    label: 'Monthly Visitors',
                    data: {!! json_encode(array_values($monthlyTrend)) !!},
                    borderColor: 'rgba(155, 89, 182, 1)',
                    backgroundColor: 'rgba(155, 89, 182, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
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
        reportType.value = 'Peak Hours Report';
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