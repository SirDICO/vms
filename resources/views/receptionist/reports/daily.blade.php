@extends('layouts.app')

@section('title', 'Daily Visitor Report - VMS')

@section('page-title', 'Daily Visitor Report')
@section('page-description', "Detailed visitor report for  $date ")

@section('header-actions')
    <div class="d-flex">
        <a href="{{ route('receptionist.reports.index') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-2"></i> Back to Reports
        </a>
        <button type="button" class="btn btn-success me-2" onclick="exportReport()">
            <i class="fas fa-file-export me-2"></i> Export
        </button>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#dateModal">
            <i class="fas fa-calendar-alt me-2"></i> Change Date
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
                <h2 class="stat-number">{{ $totalVisitors }}</h2>
                <p class="stat-label">Total Visitors</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h2 class="stat-number">{{ number_format($avgWaitingTime, 1) }}m</h2>
                <p class="stat-label">Avg Waiting Time</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-info text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <h2 class="stat-number">{{ number_format($avgDuration, 1) }}m</h2>
                <p class="stat-label">Avg Duration</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-success text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-building"></i>
                </div>
                <h2 class="stat-number">{{ $officeHolderStats->count() }}</h2>
                <p class="stat-label">Office Holders</p>
            </div>
        </div>
    </div>
</div>

<!-- Status Distribution -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i> Status Distribution
                </h5>
            </div>
            <div class="card-body">
                @if($byStatus->count() > 0)
                <div class="row">
                    @foreach($byStatus as $status => $count)
                    <div class="col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                @php
                                    $badgeClass = [
                                        'waiting' => 'warning',
                                        'in_meeting' => 'success',
                                        'checked_in' => 'primary',
                                        'checked_out' => 'info',
                                        'cancelled' => 'danger',
                                        'scheduled' => 'secondary',
                                    ][$status] ?? 'light';
                                @endphp
                                <span class="badge bg-{{ $badgeClass }} p-2 me-3">
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ $count }}</strong>
                                    <span class="text-muted">
                                        {{ number_format(($count / $totalVisitors) * 100, 1) }}%
                                    </span>
                                </div>
                                <div class="progress mt-1" style="height: 8px;">
                                    <div class="progress-bar bg-{{ $badgeClass }}" 
                                         style="width: {{ ($count / $totalVisitors) * 100 }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No status data available</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Visit Type Distribution -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-tags me-2"></i> Visit Type Distribution
                </h5>
            </div>
            <div class="card-body">
                @if($byVisitType->count() > 0)
                <div class="row">
                    @foreach($byVisitType as $type => $count)
                    <div class="col-12 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                @php
                                    $badgeClass = $type === 'official' ? 'primary' : 'info';
                                @endphp
                                <span class="badge bg-{{ $badgeClass }} p-2 me-3">
                                    {{ ucfirst($type) }}
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ $count }}</strong>
                                    <span class="text-muted">
                                        {{ number_format(($count / $totalVisitors) * 100, 1) }}%
                                    </span>
                                </div>
                                <div class="progress mt-1" style="height: 8px;">
                                    <div class="progress-bar bg-{{ $badgeClass }}" 
                                         style="width: {{ ($count / $totalVisitors) * 100 }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No visit type data available</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Peak Hours Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i> Visitor Traffic by Hour
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="peakHoursChart"></canvas>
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
                    <i class="fas fa-user-tie me-2"></i> Top Office Holders
                </h5>
            </div>
            <div class="card-body">
                @if($officeHolderStats->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Office Holder</th>
                                <th>Visitor Count</th>
                                <th>Percentage</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($officeHolderStats as $name => $count)
                            <tr>
                                <td>
                                    <strong>{{ $name }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $count }}</span>
                                </td>
                                <td>
                                    {{ number_format(($count / $totalVisitors) * 100, 1) }}%
                                </td>
                                <td>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-primary" 
                                             style="width: {{ ($count / $totalVisitors) * 100 }}%"></div>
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
                        Showing all visitors for {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}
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
                                <th>Waiting Time</th>
                                <th>Duration</th>
                                <th>Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($visitors as $visitor)
                            <tr class="@if($visitor->status === 'waiting' && $visitor->waiting_time_minutes > 30) table-warning @endif">
                                <td>
                                    <strong>{{ $visitor->full_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $visitor->company }}</small>
                                </td>
                                <td>{{ $visitor->officeHolder->name ?? 'N/A' }}</td>
                                <td>
                                    {{ $visitor->check_in_time ? $visitor->check_in_time->format('h:i A') : 'N/A' }}
                                </td>
                                <td>{!! $visitor->status_badge !!}</td>
                                <td>
                                    @if($visitor->waiting_time_minutes)
                                        {{ $visitor->waiting_time }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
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
                    <p class="text-muted mb-4">No visitors were checked in on this date.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Date Change Modal -->
<div class="modal fade" id="dateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Select Date
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="dateForm" method="GET" action="{{ route('receptionist.reports.daily-visitor') }}">
                    <div class="mb-3">
                        <label class="form-label">Select Date</label>
                        <input type="date" class="form-control" name="date" 
                               value="{{ $date }}"
                               max="{{ date('Y-m-d') }}">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitDateForm()">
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
    
    .table-warning {
        background-color: rgba(255, 193, 7, 0.1);
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Initialize peak hours chart
    $(document).ready(function() {
        const ctx = document.getElementById('peakHoursChart').getContext('2d');
        const peakHoursChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($peakHours)) !!},
                datasets: [{
                    label: 'Number of Visitors',
                    data: {!! json_encode(array_values($peakHours)) !!},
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
    });
    
    function submitDateForm() {
        $('#dateForm').submit();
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
        reportType.value = 'Daily Visitor Report';
        form.appendChild(reportType);
        
        const format = document.createElement('input');
        format.type = 'hidden';
        format.name = 'format';
        format.value = 'csv';
        form.appendChild(format);
        
        const date = document.createElement('input');
        date.type = 'hidden';
        date.name = 'date';
        date.value = '{{ $date }}';
        form.appendChild(date);
        
        document.body.appendChild(form);
        form.submit();
    }
</script>
@endpush