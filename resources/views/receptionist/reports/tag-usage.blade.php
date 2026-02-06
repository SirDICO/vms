@extends('layouts.app')

@section('title', 'Tag Usage Report - VMS')

@section('page-title', 'Tag Usage Report')
@section('page-description', 'Tag issuance, return, and status analysis from ' . $startDate->format("M d, Y") . ' to ' . $endDate->format("M d, Y"))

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
    <div class="col-md-2 col-6 mb-4">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h2 class="stat-number">{{ number_format($totalTags) }}</h2>
                <p class="stat-label">Total Tags</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-2 col-6 mb-4">
        <div class="card stat-card bg-success text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="stat-number">{{ number_format($availableTags) }}</h2>
                <p class="stat-label">Available</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-2 col-6 mb-4">
        <div class="card stat-card bg-info text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <h2 class="stat-number">{{ number_format($issuedTags) }}</h2>
                <p class="stat-label">Issued</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-2 col-6 mb-4">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h2 class="stat-number">{{ number_format($damagedTags) }}</h2>
                <p class="stat-label">Damaged</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-2 col-6 mb-4">
        <div class="card stat-card bg-danger text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h2 class="stat-number">{{ number_format($lostTags) }}</h2>
                <p class="stat-label">Lost</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-2 col-6 mb-4">
        <div class="card stat-card bg-secondary text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-ban"></i>
                </div>
                <h2 class="stat-number">{{ number_format($retiredTags) }}</h2>
                <p class="stat-label">Retired</p>
            </div>
        </div>
    </div>
</div>

<!-- Daily Issuance Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i> Daily Tag Issuance Trend
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="dailyIssuanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tag Status Distribution -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i> Tag Status Distribution
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="statusDistributionChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-palette me-2"></i> Color Distribution
                </h5>
            </div>
            <div class="card-body">
                @if($colorDistribution->count() > 0)
                <div class="row">
                    @foreach($colorDistribution as $color)
                    <div class="col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <span class="badge p-3 me-3" 
                                      style="background-color: {{ $color->color }}; color: white;">
                                    {{ ucfirst($color->color) }}
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ $color->count }}</strong>
                                    <span class="text-muted">
                                        {{ number_format(($color->count / $totalTags) * 100, 1) }}%
                                    </span>
                                </div>
                                <div class="progress mt-1" style="height: 8px;">
                                    <div class="progress-bar" 
                                         style="width: {{ ($color->count / $totalTags) * 100 }}%; background-color: {{ $color->color }}"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-palette fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No color data available</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Most Used Tags -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-trophy me-2"></i> Most Used Tags (Top 10)
                </h5>
            </div>
            <div class="card-body">
                @if($mostUsedTags->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tag Number</th>
                                <th>Color</th>
                                <th>Usage Count</th>
                                <th>Last Issued</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mostUsedTags as $tag)
                            <tr>
                                <td>
                                    <strong>{{ $tag->tag_number }}</strong>
                                </td>
                                <td>{!! $tag->color_badge !!}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $tag->usage_count }}</span>
                                </td>
                                <td>
                                    <small>{{ $tag->formatted_last_issued }}</small>
                                </td>
                                <td>{!! $tag->status_badge !!}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-trophy fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No tag usage data available</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-clock me-2"></i> Least Used Available Tags
                </h5>
            </div>
            <div class="card-body">
                @if($leastUsedTags->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tag Number</th>
                                <th>Color</th>
                                <th>Usage Count</th>
                                <th>Last Issued</th>
                                <th>Days Since Use</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($leastUsedTags as $tag)
                            <tr>
                                <td>
                                    <strong>{{ $tag->tag_number }}</strong>
                                </td>
                                <td>{!! $tag->color_badge !!}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $tag->usage_count }}</span>
                                </td>
                                <td>
                                    <small>{{ $tag->formatted_last_issued }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $tag->days_since_last_use }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No available tag data</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Status Changes -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i> Recent Status Changes
                </h5>
            </div>
            <div class="card-body">
                @if($statusChanges->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Tag</th>
                                <th>Action</th>
                                <th>User</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($statusChanges as $log)
                            <tr>
                                <td>{{ $log->created_at->format('M d, h:i A') }}</td>
                                <td>
                                    <strong>{{ $log->tag->tag_number ?? 'N/A' }}</strong>
                                </td>
                                <td>
                                    <i class="{{ $log->action_icon }} me-2"></i>
                                    {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                </td>
                                <td>{{ $log->user->name ?? 'System' }}</td>
                                <td>{{ $log->formatted_details }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No recent status changes</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- All Tags -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i> All Tags in Date Range
                    <span class="badge bg-primary ms-2">{{ $tags->count() }}</span>
                </h5>
                <div>
                    <small class="text-muted">
                        Showing tags used from {{ $startDate->format('M d') }} to {{ $endDate->format('M d, Y') }}
                    </small>
                </div>
            </div>
            <div class="card-body">
                @if($tags->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tag Number</th>
                                <th>Color</th>
                                <th>Status</th>
                                <th>Current Visitor</th>
                                <th>Last Visitor</th>
                                <th>Last Issued</th>
                                <th>Usage Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tags as $tag)
                            <tr>
                                <td>
                                    <strong>{{ $tag->tag_number }}</strong>
                                </td>
                                <td>{!! $tag->color_badge !!}</td>
                                <td>{!! $tag->status_badge !!}</td>
                                <td>
                                    @if($tag->currentVisitor)
                                    <div>
                                        <strong>{{ $tag->currentVisitor->full_name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $tag->currentVisitor->company }}</small>
                                    </div>
                                    @else
                                    <span class="text-muted">None</span>
                                    @endif
                                </td>
                                <td>
                                    @if($tag->lastVisitor)
                                    <div>
                                        <strong>{{ $tag->lastVisitor->full_name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $tag->lastVisitor->company }}</small>
                                    </div>
                                    @else
                                    <span class="text-muted">None</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $tag->formatted_last_issued }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $tag->usage_count }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-tags fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No tags found</h5>
                    <p class="text-muted mb-4">No tags were used during this date range.</p>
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
                <form id="dateRangeForm" method="GET" action="{{ route('receptionist.reports.tag-usage') }}">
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
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
        // Daily Issuance Chart
        const dailyCtx = document.getElementById('dailyIssuanceChart').getContext('2d');
        const dailyLabels = {!! json_encode(array_keys($dailyIssuance)) !!};
        const dailyData = {!! json_encode(array_values($dailyIssuance)) !!};
        
        new Chart(dailyCtx, {
            type: 'bar',
            data: {
                labels: dailyLabels.map(date => new Date(date).toLocaleDateString('en-US', { 
                    month: 'short', 
                    day: 'numeric' 
                })),
                datasets: [{
                    label: 'Tags Issued',
                    data: dailyData,
                    backgroundColor: 'rgba(52, 152, 219, 0.7)',
                    borderColor: 'rgba(52, 152, 219, 1)',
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

        // Status Distribution Chart
        const statusCtx = document.getElementById('statusDistributionChart').getContext('2d');
        const statusData = [
            {{ $availableTags }},
            {{ $issuedTags }},
            {{ $damagedTags }},
            {{ $lostTags }},
            {{ $retiredTags }}
        ];
        
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Available', 'Issued', 'Damaged', 'Lost', 'Retired'],
                datasets: [{
                    data: statusData,
                    backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#dc3545', '#6c757d'],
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
        reportType.value = 'Tag Usage Report';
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