@extends('layouts.app')

@section('title', 'Generate Reports - VMS')

@section('page-title', 'Generate Reports')
@section('page-description', 'Analytics and reporting for visitor management')

@section('header-actions')
    <a href="{{ route('receptionist.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
    </a>
@endsection

@section('content')
<div class="row">
    <!-- Quick Stats -->
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h2 class="stat-number">{{ number_format($stats['today_visitors']) }}</h2>
                <p class="stat-label">Today's Visitors</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-success text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-calendar-week"></i>
                </div>
                <h2 class="stat-number">{{ number_format($stats['week_visitors']) }}</h2>
                <p class="stat-label">This Week</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-info text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h2 class="stat-number">{{ number_format($stats['month_visitors']) }}</h2>
                <p class="stat-label">This Month</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h2 class="stat-number">{{ number_format($stats['avg_waiting_time'], 1) }}m</h2>
                <p class="stat-label">Avg Waiting Time</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Report Generator -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-bolt me-2"></i> Quick Reports
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                                <h5>Visitor Count Report</h5>
                                <p class="text-muted">Get visitor counts for specific periods</p>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary" onclick="generateQuickReport('today', 'visitors')">
                                        Today
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary" onclick="generateQuickReport('yesterday', 'visitors')">
                                        Yesterday
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary" onclick="generateQuickReport('last_week', 'visitors')">
                                        Last Week
                                    </button>
                                </div>
                                <div id="visitorReportResult" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-tags fa-3x text-success mb-3"></i>
                                <h5>Tag Usage Report</h5>
                                <p class="text-muted">Track tag issuance and returns</p>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-success" onclick="generateQuickReport('today', 'tags')">
                                        Today
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" onclick="generateQuickReport('yesterday', 'tags')">
                                        Yesterday
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" onclick="generateQuickReport('last_week', 'tags')">
                                        Last Week
                                    </button>
                                </div>
                                <div id="tagReportResult" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-user-tie fa-3x text-info mb-3"></i>
                                <h5>Office Holder Report</h5>
                                <p class="text-muted">Identify busiest office holders</p>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-info" onclick="generateQuickReport('today', 'office_holders')">
                                        Today
                                    </button>
                                    <button class="btn btn-sm btn-outline-info" onclick="generateQuickReport('yesterday', 'office_holders')">
                                        Yesterday
                                    </button>
                                    <button class="btn btn-sm btn-outline-info" onclick="generateQuickReport('last_week', 'office_holders')">
                                        Last Week
                                    </button>
                                </div>
                                <div id="officeHolderReportResult" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Popular Reports -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i> Available Reports
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($popularReports as $report)
                    <div class="col-md-4 mb-4">
                        <div class="card report-card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-start">
                                    <div class="report-icon me-3">
                                        <i class="fas fa-{{ $report['icon'] }} fa-2x text-{{ $report['color'] }}"></i>
                                    </div>
                                    <div>
                                        <h5 class="card-title mb-2">{{ $report['name'] }}</h5>
                                        <p class="card-text text-muted mb-3">
                                            Generate detailed {{ strtolower($report['name']) }} with filters and export options.
                                        </p>
                                        @php
                                            // Map report names to route names
                                            $routeMap = [
                                                'Daily Visitor Report' => 'receptionist.reports.daily-visitor',
                                                'Visitor History Report' => 'receptionist.reports.visitor-history',
                                                'Tag Usage Report' => 'receptionist.reports.tag-usage',
                                                'Office Holder Report' => 'receptionist.reports.office-holder',
                                                'Peak Hours Report' => 'receptionist.reports.peak-hours',
                                                'Visitor Duration Report' => 'receptionist.reports.visitor-duration',
                                            ];
                                            $routeName = $routeMap[$report['name']] ?? '#';
                                        @endphp
                                        
                                        @if($routeName !== '#')
                                        <a href="{{ route($routeName) }}" 
                                           class="btn btn-outline-{{ $report['color'] }}">
                                            <i class="fas fa-play me-2"></i> Generate Report
                                        </a>
                                        @else
                                        <button class="btn btn-outline-{{ $report['color'] }} disabled">
                                            <i class="fas fa-play me-2"></i> Coming Soon
                                        </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Additional Reports -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h5 class="mb-3">More Reports</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">
                                            <i class="fas fa-calendar-alt me-2 text-primary"></i>
                                            Custom Date Range Report
                                        </h6>
                                        <p class="card-text text-muted">
                                            Generate reports for any date range with detailed statistics.
                                        </p>
                                        <a href="{{ route('receptionist.reports.custom-range') }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-sliders-h me-2"></i> Configure
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">
                                            <i class="fas fa-clock me-2 text-success"></i>
                                            Peak Hours Analysis
                                        </h6>
                                        <p class="card-text text-muted">
                                            Identify busiest hours and days for better resource planning.
                                        </p>
                                        <a href="{{ route('receptionist.reports.peak-hours') }}" class="btn btn-sm btn-success">
                                            <i class="fas fa-chart-line me-2"></i> Analyze
                                        </a>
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

<!-- Report Tips -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-lightbulb me-2"></i> Report Tips
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-filter text-primary me-3"></i>
                            </div>
                            <div>
                                <h6>Use Filters Wisely</h6>
                                <p class="text-muted mb-0">
                                    Apply date filters to narrow down results and get more accurate insights.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-download text-success me-3"></i>
                            </div>
                            <div>
                                <h6>Export Regularly</h6>
                                <p class="text-muted mb-0">
                                    Export reports monthly for record-keeping and compliance purposes.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-chart-pie text-info me-3"></i>
                            </div>
                            <div>
                                <h6>Analyze Trends</h6>
                                <p class="text-muted mb-0">
                                    Look for patterns in peak hours and busy days to optimize staffing.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .report-card {
        transition: transform 0.3s, box-shadow 0.3s;
        border-left: 4px solid var(--primary-color);
    }
    
    .report-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .report-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background-color: rgba(52, 152, 219, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stat-card {
        text-align: center;
        padding: 15px;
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
<script>
    function generateQuickReport(period, type) {
        // Show loading - Fixed ID mapping
        let resultId;
        switch(type) {
            case 'visitors':
                resultId = 'visitorReportResult'; // Fixed: removed extra 's'
                break;
            case 'tags':
                resultId = 'tagReportResult';
                break;
            case 'office_holders':
                resultId = 'officeHolderReportResult';
                break;
        }
        
        $('#' + resultId).html('<div class="spinner-border spinner-border-sm text-primary"></div> Loading...');
        
        $.ajax({
            url: '{{ route("receptionist.reports.quick-report") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                type: period,
                report: type
            },
            success: function(response) {
                if (response.success) {
                    let html = '';
                    const data = response.data;
                    
                    switch (type) {
                        case 'visitors':
                            html = `
                                <div class="alert alert-primary py-2 mb-0">
                                    <div class="small">${data.period.replace('_', ' ').toUpperCase()}</div>
                                    <strong>${data.count} visitors</strong><br>
                                    <small>Avg: ${data.avg_duration} minutes</small>
                                </div>
                            `;
                            break;
                            
                        case 'tags':
                            html = `
                                <div class="alert alert-success py-2 mb-0">
                                    <div class="small">${data.period.replace('_', ' ').toUpperCase()}</div>
                                    <strong>${data.issued} issued</strong><br>
                                    <small>${data.returned} returned</small>
                                </div>
                            `;
                            break;
                            
                        case 'office_holders':
                            html = `
                                <div class="alert alert-info py-2 mb-0">
                                    <div class="small">${data.period.replace('_', ' ').toUpperCase()}</div>
                                    <strong>${data.top_holder}</strong><br>
                                    <small>${data.visitor_count} visitors</small>
                                </div>
                            `;
                            break;
                    }
                    
                    $('#' + resultId).html(html);
                } else {
                    $('#' + resultId).html('<div class="alert alert-danger py-2 mb-0">Failed to load data</div>');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                console.error('Response:', xhr.responseText);
                $('#' + resultId).html('<div class="alert alert-danger py-2 mb-0">Failed to generate report</div>');
            }
        });
    }
    
    // Auto-generate today's visitor report on page load
    $(document).ready(function() {
        // Check if jQuery is loaded
        if (typeof $ === 'undefined') {
            console.error('jQuery is not loaded!');
            return;
        }
        
        generateQuickReport('today', 'visitors');
    });
</script>
@endpush