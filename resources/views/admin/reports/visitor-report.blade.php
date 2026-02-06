@extends('layouts.app')

@section('title', 'Visitor Report - VMS')

@section('page-title', 'Visitor Report')
@section('page-description', 'Detailed visitor statistics and analytics')

@section('header-actions')
<div class="d-flex align-items-center gap-2">
    <form method="GET" class="d-flex gap-2">
        <select name="report_type" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="daily" {{ request('report_type') == 'daily' ? 'selected' : '' }}>Daily</option>
            <option value="weekly" {{ request('report_type') == 'weekly' ? 'selected' : '' }}>Weekly</option>
            <option value="monthly" {{ request('report_type') == 'monthly' ? 'selected' : '' }}>Monthly</option>
            <option value="custom" {{ request('report_type') == 'custom' ? 'selected' : '' }}>Custom</option>
        </select>
        
        @if(request('report_type') == 'custom')
        <input type="date" name="date_from" class="form-control form-control-sm" 
               value="{{ request('date_from') }}" placeholder="From">
        <input type="date" name="date_to" class="form-control form-control-sm" 
               value="{{ request('date_to') }}" placeholder="To">
        @endif
        
        <select name="format" class="form-select form-select-sm" onchange="exportReport(this.value)">
            <option value="">Export Format</option>
            <option value="pdf">PDF</option>
            <option value="csv">CSV</option>
            <option value="excel">Excel</option>
        </select>
        
        <button type="submit" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-filter"></i>
        </button>
    </form>
</div>
@endsection

@section('content')
<!-- Report Header -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <h4 class="mb-1">Visitor Report</h4>
                <p class="text-muted mb-0">
                    Period: {{ $dateFrom->format('M d, Y') }} to {{ $dateTo->format('M d, Y') }}
                    @if($reportType != 'custom')
                    ({{ ucfirst($reportType) }})
                    @endif
                </p>
                <small class="text-muted">Generated on {{ now()->format('M d, Y h:i A') }}</small>
            </div>
            <div class="col-md-4 text-md-end">
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-print me-1"></i> Print Report
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Summary -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h2>{{ $statistics['total_visitors'] }}</h2>
                <small>Total Visitors</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h2>{{ $statistics['checked_in'] }}</h2>
                <small>Checked In</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h2>{{ $statistics['official_visits'] }}</h2>
                <small>Official Visits</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h2>
                    @if($statistics['avg_duration'])
                        {{ round($statistics['avg_duration']) }}m
                    @else
                        N/A
                    @endif
                </h2>
                <small>Avg Duration</small>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Visitor List -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Visitor Details</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Visitor ID</th>
                        <th>Name</th>
                        <th>Company</th>
                        <th>To See</th>
                        <th>Check-in Time</th>
                        <th>Check-out Time</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Visit Type</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($visitors as $visitor)
                    <tr>
                        <td>{{ $visitor->visitor_code }}</td>
                        <td>{{ $visitor->full_name }}</td>
                        <td>{{ $visitor->company ?? 'N/A' }}</td>
                        <td>{{ $visitor->officeHolder->name ?? 'N/A' }}</td>
                        <td>
                            @if($visitor->check_in_time)
                                {{ $visitor->check_in_time->format('M d, h:i A') }}
                            @else
                                N/A
                            @endif
                        </td>
                        <td>
                            @if($visitor->check_out_time)
                                {{ $visitor->check_out_time->format('M d, h:i A') }}
                            @else
                                N/A
                            @endif
                        </td>
                        <td>{{ $visitor->duration }}</td>
                        <td>{!! $visitor->status_badge !!}</td>
                        <td>{!! $visitor->visit_type_badge !!}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($visitors->isEmpty())
        <div class="text-center py-4">
            <i class="fas fa-users fa-3x text-muted mb-3"></i>
            <p class="text-muted">No visitor data found for the selected period.</p>
        </div>
        @endif
    </div>
</div>

<!-- Additional Statistics -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Report Statistics</h5>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-6">Total Visitors:</dt>
                    <dd class="col-sm-6">{{ $statistics['total_visitors'] }}</dd>
                    
                    <dt class="col-sm-6">Checked In:</dt>
                    <dd class="col-sm-6">{{ $statistics['checked_in'] }}</dd>
                    
                    <dt class="col-sm-6">Checked Out:</dt>
                    <dd class="col-sm-6">{{ $statistics['checked_out'] }}</dd>
                    
                    <dt class="col-sm-6">Official Visits:</dt>
                    <dd class="col-sm-6">{{ $statistics['official_visits'] }}</dd>
                    
                    <dt class="col-sm-6">Personal Visits:</dt>
                    <dd class="col-sm-6">{{ $statistics['personal_visits'] }}</dd>
                    
                    <dt class="col-sm-6">Average Duration:</dt>
                    <dd class="col-sm-6">
                        @if($statistics['avg_duration'])
                            {{ round($statistics['avg_duration']) }} minutes
                        @else
                            N/A
                        @endif
                    </dd>
                    
                    <dt class="col-sm-6">Average Waiting Time:</dt>
                    <dd class="col-sm-6">
                        @if($statistics['avg_waiting_time'])
                            {{ round($statistics['avg_waiting_time']) }} minutes
                        @else
                            N/A
                        @endif
                    </dd>
                    
                    <dt class="col-sm-6">Top Office Holder:</dt>
                    <dd class="col-sm-6">
                        @if($statistics['top_office_holder'])
                            {{ $statistics['top_office_holder']->name }} ({{ $statistics['top_office_holder']->count }} visitors)
                        @else
                            N/A
                        @endif
                    </dd>
                </dl>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Report Summary</h5>
            </div>
            <div class="card-body">
                <h6>Key Insights:</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        {{ $statistics['checked_in'] }} visitors checked in during this period
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-users text-primary me-2"></i>
                        {{ $statistics['official_visits'] }} official visits vs {{ $statistics['personal_visits'] }} personal visits
                    </li>
                    @if($statistics['avg_duration'])
                    <li class="mb-2">
                        <i class="fas fa-clock text-info me-2"></i>
                        Average visit duration: {{ round($statistics['avg_duration']) }} minutes
                    </li>
                    @endif
                    @if($statistics['top_office_holder'])
                    <li class="mb-2">
                        <i class="fas fa-user-tie text-warning me-2"></i>
                        {{ $statistics['top_office_holder']->name }} received the most visitors
                    </li>
                    @endif
                </ul>
                
                <div class="mt-4">
                    <h6>Report Information:</h6>
                    <small class="text-muted">
                        <div>Generated By: {{ auth()->user()->name }}</div>
                        <div>Date Range: {{ $dateFrom->format('M d, Y') }} to {{ $dateTo->format('M d, Y') }}</div>
                        <div>Total Records: {{ $visitors->count() }}</div>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function exportReport(format) {
        if (!format) return;
        
        const url = new URL(window.location.href);
        url.searchParams.set('format', format);
        window.location.href = url.toString();
    }
    
    // Auto-apply custom date fields
    document.querySelector('select[name="report_type"]').addEventListener('change', function() {
        if (this.value === 'custom') {
            // Show date input fields (you might need to add them dynamically)
        }
    });
</script>

<style>
    @media print {
        .no-print {
            display: none !important;
        }
        
        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
        
        .btn {
            display: none !important;
        }
        
        .navbar, footer {
            display: none !important;
        }
        
        body {
            padding: 0 !important;
            margin: 0 !important;
        }
    }
    
    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
    }
</style>
@endsection