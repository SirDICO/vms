@extends('layouts.app')

@section('title', 'Reports - VMS')

@section('page-title', 'Reports Dashboard')
@section('page-description', 'Generate and export various reports')

@section('header-actions')
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#customReportModal">
    <i class="fas fa-plus me-1"></i> Custom Report
</button>
@endsection

@section('content')
<!-- Custom Report Modal -->
<div class="modal fade" id="customReportModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create Custom Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="customReportForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Report Name *</label>
                            <input type="text" name="report_name" class="form-control" placeholder="e.g., Weekly Visitor Analysis" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Report Type *</label>
                            <select name="report_type" class="form-select" required>
                                <option value="visitor">Visitor Report</option>
                                <option value="meeting">Meeting Report</option>
                                <option value="attendance">Attendance Report</option>
                                <option value="user_activity">User Activity Report</option>
                                <option value="summary">Summary Report</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date From</label>
                            <input type="date" name="parameters[date_from]" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date To</label>
                            <input type="date" name="parameters[date_to]" class="form-control">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="save_template" class="form-check-input" id="saveTemplate">
                            <label class="form-check-label" for="saveTemplate">Save as template for future use</label>
                        </div>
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

<!-- Report Types Grid -->
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card report-card" onclick="window.location.href='{{ route('admin.reports.visitor') }}?report_type=daily'">
            <div class="card-body text-center">
                <div class="report-icon bg-primary">
                    <i class="fas fa-users"></i>
                </div>
                <h5 class="mt-3 mb-2">Visitor Report</h5>
                <p class="text-muted">Detailed visitor statistics and analytics</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('admin.reports.visitor') }}?report_type=daily" class="btn btn-sm btn-outline-primary">Daily</a>
                    <a href="{{ route('admin.reports.visitor') }}?report_type=weekly" class="btn btn-sm btn-outline-primary">Weekly</a>
                    <a href="{{ route('admin.reports.visitor') }}?report_type=monthly" class="btn btn-sm btn-outline-primary">Monthly</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card report-card" onclick="window.location.href='{{ route('admin.reports.meeting') }}?report_type=daily'">
            <div class="card-body text-center">
                <div class="report-icon bg-success">
                    <i class="fas fa-handshake"></i>
                </div>
                <h5 class="mt-3 mb-2">Meeting Report</h5>
                <p class="text-muted">Meeting notes, outcomes, and follow-ups</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('admin.reports.meeting') }}?report_type=daily" class="btn btn-sm btn-outline-success">Daily</a>
                    <a href="{{ route('admin.reports.meeting') }}?report_type=weekly" class="btn btn-sm btn-outline-success">Weekly</a>
                    <a href="{{ route('admin.reports.meeting') }}?report_type=monthly" class="btn btn-sm btn-outline-success">Monthly</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card report-card" onclick="window.location.href='{{ route('admin.reports.attendance') }}?report_type=daily'">
            <div class="card-body text-center">
                <div class="report-icon bg-warning">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h5 class="mt-3 mb-2">Attendance Report</h5>
                <p class="text-muted">Visitor attendance patterns and trends</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('admin.reports.attendance') }}?report_type=daily" class="btn btn-sm btn-outline-warning">Daily</a>
                    <a href="{{ route('admin.reports.attendance') }}?report_type=weekly" class="btn btn-sm btn-outline-warning">Weekly</a>
                    <a href="{{ route('admin.reports.attendance') }}?report_type=monthly" class="btn btn-sm btn-outline-warning">Monthly</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card report-card" onclick="window.location.href='{{ route('admin.reports.user-activity') }}?report_type=daily'">
            <div class="card-body text-center">
                <div class="report-icon bg-info">
                    <i class="fas fa-user-clock"></i>
                </div>
                <h5 class="mt-3 mb-2">User Activity Report</h5>
                <p class="text-muted">System user activities and actions</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('admin.reports.user-activity') }}?report_type=daily" class="btn btn-sm btn-outline-info">Daily</a>
                    <a href="{{ route('admin.reports.user-activity') }}?report_type=weekly" class="btn btn-sm btn-outline-info">Weekly</a>
                    <a href="{{ route('admin.reports.user-activity') }}?report_type=monthly" class="btn btn-sm btn-outline-info">Monthly</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card report-card" onclick="window.location.href='{{ route('admin.reports.summary') }}?report_type=daily'">
            <div class="card-body text-center">
                <div class="report-icon bg-secondary">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <h5 class="mt-3 mb-2">Summary Report</h5>
                <p class="text-muted">Comprehensive system summary</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('admin.reports.summary') }}?report_type=daily" class="btn btn-sm btn-outline-secondary">Daily</a>
                    <a href="{{ route('admin.reports.summary') }}?report_type=weekly" class="btn btn-sm btn-outline-secondary">Weekly</a>
                    <a href="{{ route('admin.reports.summary') }}?report_type=monthly" class="btn btn-sm btn-outline-secondary">Monthly</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card report-card" onclick="window.location.href='{{ route('admin.reports.visitor-log') }}?report_type=daily'">
            <div class="card-body text-center">
                <div class="report-icon bg-danger">
                    <i class="fas fa-history"></i>
                </div>
                <h5 class="mt-3 mb-2">Visitor Log Report</h5>
                <p class="text-muted">Detailed visitor activity logs</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('admin.reports.visitor-log') }}?report_type=daily" class="btn btn-sm btn-outline-danger">Daily</a>
                    <a href="{{ route('admin.reports.visitor-log') }}?report_type=weekly" class="btn btn-sm btn-outline-danger">Weekly</a>
                    <a href="{{ route('admin.reports.visitor-log') }}?report_type=monthly" class="btn btn-sm btn-outline-danger">Monthly</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Reports -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recently Generated Reports</h5>
                <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Report Name</th>
                                <th>Type</th>
                                <th>Generated On</th>
                                <th>Period</th>
                                <th>Format</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- This would be populated with real data from database -->
                            <tr>
                                <td>Weekly Visitor Summary</td>
                                <td><span class="badge bg-primary">Visitor</span></td>
                                <td>{{ now()->subDays(2)->format('M d, Y') }}</td>
                                <td>Last Week</td>
                                <td>PDF</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info">View</button>
                                    <button class="btn btn-sm btn-outline-success">Download</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Monthly Attendance</td>
                                <td><span class="badge bg-warning">Attendance</span></td>
                                <td>{{ now()->subDays(5)->format('M d, Y') }}</td>
                                <td>November 2024</td>
                                <td>Excel</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info">View</button>
                                    <button class="btn btn-sm btn-outline-success">Download</button>
                                </td>
                            </tr>
                            <tr>
                                <td>User Activity Analysis</td>
                                <td><span class="badge bg-info">User Activity</span></td>
                                <td>{{ now()->subDays(7)->format('M d, Y') }}</td>
                                <td>Last 30 Days</td>
                                <td>CSV</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info">View</button>
                                    <button class="btn btn-sm btn-outline-success">Download</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Handle custom report form submission
    document.getElementById('customReportForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('{{ route("admin.reports.generate-custom") }}', {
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
                alert('Custom report generated successfully!');
                // You could redirect to the report or show it in a modal
                console.log('Report Data:', data.data);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error generating custom report.');
        });
    });
    
    // Make report cards clickable
    document.querySelectorAll('.report-card').forEach(card => {
        card.style.cursor = 'pointer';
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.1)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 2px 4px rgba(0,0,0,0.1)';
        });
    });
</script>

<style>
    .report-card {
        transition: all 0.3s ease;
        border-radius: 10px;
        height: 100%;
    }
    
    .report-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        font-size: 2rem;
        color: white;
    }
    
    .report-card h5 {
        font-weight: 600;
    }
    
    .report-card p {
        font-size: 0.9rem;
        min-height: 40px;
    }
</style>
@endsection