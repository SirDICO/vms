@extends('layouts.app')

@section('title', 'Reports - VMS')

@section('page-title', 'Reports & Analytics')
@section('page-description', 'Generate detailed reports and analytics')

@section('content')
<div class="row">
    <!-- Quick Report Cards -->
    <div class="col-md-3 mb-4">
        <a href="{{ route('office-holder.reports.visitor') }}" class="text-decoration-none">
            <div class="card stat-card bg-primary text-white">
                <div class="card-body text-center">
                    <div class="stat-icon">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                    <h4 class="mt-3">Visitor Report</h4>
                    <p class="mb-0">Detailed visitor analysis with filters</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-3 mb-4">
        <a href="{{ route('office-holder.reports.meeting') }}" class="text-decoration-none">
            <div class="card stat-card bg-success text-white">
                <div class="card-body text-center">
                    <div class="stat-icon">
                        <i class="fas fa-handshake fa-2x"></i>
                    </div>
                    <h4 class="mt-3">Meeting Report</h4>
                    <p class="mb-0">Meeting notes and outcomes analysis</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-3 mb-4">
        <a href="{{ route('office-holder.reports.waiting-time') }}" class="text-decoration-none">
            <div class="card stat-card bg-warning text-white">
                <div class="card-body text-center">
                    <div class="stat-icon">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <h4 class="mt-3">Waiting Time</h4>
                    <p class="mb-0">Visitor waiting time analysis</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-3 mb-4">
        <a href="{{ route('office-holder.reports.productivity') }}" class="text-decoration-none">
            <div class="card stat-card bg-info text-white">
                <div class="card-body text-center">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line fa-2x"></i>
                    </div>
                    <h4 class="mt-3">Productivity</h4>
                    <p class="mb-0">Your meeting productivity metrics</p>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="row">
    <!-- Custom Report Generator -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Custom Report Generator</h5>
            </div>
            <div class="card-body">
                <form id="customReportForm" method="GET" action="{{ route('office-holder.reports.custom') }}" target="_blank">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="report_type" class="form-label">Report Type *</label>
                            <select class="form-select" id="report_type" name="report_type" required>
                                <option value="">Select Report Type</option>
                                <option value="visitor_summary">Visitor Summary</option>
                                <option value="meeting_analysis">Meeting Analysis</option>
                                <option value="waiting_times">Waiting Times</option>
                                <option value="productivity">Productivity Analysis</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="date_range" class="form-label">Date Range *</label>
                            <select class="form-select" id="date_range" name="date_range" required>
                                <option value="today">Today</option>
                                <option value="this_week">This Week</option>
                                <option value="this_month" selected>This Month</option>
                                <option value="last_month">Last Month</option>
                                <option value="custom">Custom Range</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row" id="customDateRange" style="display: none;">
                        <div class="col-md-6 mb-3">
                            <label for="custom_start" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="custom_start" name="custom_start">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="custom_end" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="custom_end" name="custom_end">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="group_by" class="form-label">Group By</label>
                            <select class="form-select" id="group_by" name="group_by">
                                <option value="">No Grouping</option>
                                <option value="day">Day</option>
                                <option value="week">Week</option>
                                <option value="month">Month</option>
                                <option value="visit_type">Visit Type</option>
                                <option value="status">Status</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary" onclick="previewReport()">
                            <i class="fas fa-eye me-2"></i> Preview
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-download me-2"></i> Generate Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Recent Reports -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Quick Reports</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6><i class="fas fa-calendar-day text-primary me-2"></i> Today's Summary</h6>
                                <p class="text-muted small">Quick overview of today's activities</p>
                                <a href="{{ route('office-holder.reports.visitor') }}?date_from={{ date('Y-m-d') }}&date_to={{ date('Y-m-d') }}" 
                                   class="btn btn-sm btn-outline-primary">View Report</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6><i class="fas fa-chart-bar text-success me-2"></i> Weekly Analytics</h6>
                                <p class="text-muted small">This week's performance metrics</p>
                                <a href="{{ route('office-holder.reports.productivity') }}?date_from={{ date('Y-m-d', strtotime('monday this week')) }}&date_to={{ date('Y-m-d') }}" 
                                   class="btn btn-sm btn-outline-success">View Report</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6><i class="fas fa-handshake text-warning me-2"></i> Meeting Outcomes</h6>
                                <p class="text-muted small">Analysis of meeting results</p>
                                <a href="{{ route('office-holder.reports.meeting') }}" 
                                   class="btn btn-sm btn-outline-warning">View Report</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6><i class="fas fa-clock text-info me-2"></i> Waiting Analysis</h6>
                                <p class="text-muted small">Visitor waiting time trends</p>
                                <a href="{{ route('office-holder.reports.waiting-time') }}" 
                                   class="btn btn-sm btn-outline-info">View Report</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Report Statistics -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Report Statistics</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Available Reports</span>
                        <span class="badge bg-primary rounded-pill">5</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Export Formats</span>
                        <span class="badge bg-success rounded-pill">4</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Filter Options</span>
                        <span class="badge bg-warning rounded-pill">15+</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Custom Reports</span>
                        <span class="badge bg-info rounded-pill">Unlimited</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Export Options -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Quick Export</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <form action="{{ route('office-holder.reports.export.visitor') }}" method="POST" class="d-grid">
                        @csrf
                        <input type="hidden" name="date_from" value="{{ date('Y-m-01') }}">
                        <input type="hidden" name="date_to" value="{{ date('Y-m-t') }}">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-file-csv me-2"></i> Export Visitor CSV
                        </button>
                    </form>
                    
                    <form action="{{ route('office-holder.reports.export.meeting') }}" method="POST" class="d-grid">
                        @csrf
                        <input type="hidden" name="date_from" value="{{ date('Y-m-01') }}">
                        <input type="hidden" name="date_to" value="{{ date('Y-m-t') }}">
                        <button type="submit" class="btn btn-outline-success">
                            <i class="fas fa-file-excel me-2"></i> Export Meeting CSV
                        </button>
                    </form>
                    
                    <a href="{{ route('office-holder.visitors') }}?export=pdf" class="btn btn-outline-danger">
                        <i class="fas fa-file-pdf me-2"></i> Generate PDF
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Help & Tips -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i> Tips</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <small>
                        <strong>Need Help?</strong><br>
                        • Use filters to narrow down your reports<br>
                        • Export reports for offline analysis<br>
                        • Schedule regular reports via email<br>
                        • Customize report columns as needed
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Show/hide custom date range
    $('#date_range').change(function() {
        if ($(this).val() === 'custom') {
            $('#customDateRange').slideDown();
            $('#custom_start, #custom_end').prop('required', true);
        } else {
            $('#customDateRange').slideUp();
            $('#custom_start, #custom_end').prop('required', false);
        }
    });
    
    // Set default dates for custom range
    $('#custom_start').val('{{ date("Y-m-d", strtotime("-30 days")) }}');
    $('#custom_end').val('{{ date("Y-m-d") }}');
});

function previewReport() {
    const form = document.getElementById('customReportForm');
    const originalAction = form.action;
    
    // Open in new window for preview
    form.target = '_blank';
    form.action = '{{ route("office-holder.reports.custom") }}';
    form.submit();
    
    // Reset form
    form.target = '_blank';
    form.action = originalAction;
}
</script>

<style>
.stat-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.stat-icon {
    height: 60px;
    width: 60px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.card.bg-light {
    transition: all 0.3s ease;
}

.card.bg-light:hover {
    background-color: #f8f9fa !important;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
</style>
@endsection