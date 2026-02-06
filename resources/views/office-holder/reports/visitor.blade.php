@extends('layouts.app')

@section('title', 'Visitor Report - VMS')

@section('page-title', 'Visitor Report')
@section('page-description', 'Detailed analysis of visitor statistics')

@section('content')
<div class="row">
    <!-- Filters Card -->
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Report Filters</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('office-holder.reports.visitor') }}">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="date_from" class="form-label">From Date</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" 
                                   value="{{ request('date_from', date('Y-m-01')) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="date_to" class="form-label">To Date</label>
                            <input type="date" class="form-control" id="date_to" name="date_to"
                                   value="{{ request('date_to', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">All Statuses</option>
                                @foreach(['scheduled', 'waiting', 'checked_in', 'in_meeting', 'checked_out', 'cancelled', 'no_show'] as $status)
                                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="visit_type" class="form-label">Visit Type</label>
                            <select class="form-select" id="visit_type" name="visit_type">
                                <option value="">All Types</option>
                                <option value="official" {{ request('visit_type') == 'official' ? 'selected' : '' }}>Official</option>
                                <option value="personal" {{ request('visit_type') == 'personal' ? 'selected' : '' }}>Personal</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('office-holder.reports.visitor') }}" class="btn btn-outline-secondary">Clear Filters</a>
                        <button type="submit" class="btn btn-primary">Generate Report</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Statistics Cards -->
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h2 class="display-4">{{ $totalVisitors }}</h2>
                <p class="mb-0">Total Visitors</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h2 class="display-4">{{ $completedVisitors }}</h2>
                <p class="mb-0">Completed Meetings</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h2 class="display-4">{{ $scheduledVisitors }}</h2>
                <p class="mb-0">Scheduled Visits</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h2 class="display-4">{{ $cancelledVisitors }}</h2>
                <p class="mb-0">Cancelled Visits</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Average Times -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Average Waiting Time</h5>
            </div>
            <div class="card-body text-center">
                <h1 class="display-3 text-primary">
                    {{ $avgWaitTime ? round($avgWaitTime) . ' min' : 'N/A' }}
                </h1>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Average Meeting Duration</h5>
            </div>
            <div class="card-body text-center">
                <h1 class="display-3 text-success">
                    {{ $avgMeetingTime ? round($avgMeetingTime) . ' min' : 'N/A' }}
                </h1>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Average Total Duration</h5>
            </div>
            <div class="card-body text-center">
                <h1 class="display-3 text-info">
                    {{ $avgTotalTime ? round($avgTotalTime) . ' min' : 'N/A' }}
                </h1>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Charts Section -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Visitors by Hour</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Hour</th>
                                <th>Visitors</th>
                                <th width="60%">Chart</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- In the visitors by hour table -->
                            @for($i = 8; $i <= 18; $i++)
                            <tr>
                                <td>{{ sprintf('%02d:00', $i) }}</td>
                                <td>{{ $visitorsByHour[$i] ?? 0 }}</td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        @php
                                            $max = max($visitorsByHour->values()->toArray()) ?? 1;
                                            $percentage = isset($visitorsByHour[$i]) ? ($visitorsByHour[$i] / $max) * 100 : 0;
                                        @endphp
                                        <div class="progress-bar bg-primary" role="progressbar" 
                                             style="width: {{ $percentage }}%">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Visitors by Day</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Day</th>
                                <th>Visitors</th>
                                <th width="60%">Chart</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- In the visitors by day table -->
                            @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                            <tr>
                                <td>{{ $day }}</td>
                                <td>{{ $visitorsByDay[$day] ?? 0 }}</td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        @php
                                            $max = max($visitorsByDay->values()->toArray()) ?? 1;
                                            $percentage = isset($visitorsByDay[$day]) ? ($visitorsByDay[$day] / $max) * 100 : 0;
                                        @endphp
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ $percentage }}%">
                                        </div>
                                    </div>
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
    <!-- Top Visitors -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Frequent Visitors</h5>
                <span class="badge bg-primary">{{ $topVisitors->count() }} visitors</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Visitor</th>
                                <th>Visits</th>
                                <th>Last Visit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topVisitors as $visitor)
                            <tr>
                                <td>{{ $visitor->full_name }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $visitor->visit_count }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">Recent</small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Top Companies -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Top Companies</h5>
                <span class="badge bg-success">{{ $topCompanies->count() }} companies</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Visits</th>
                                <th>Frequency</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topCompanies as $company)
                            <tr>
                                <td>{{ $company->company }}</td>
                                <td>
                                    <span class="badge bg-success">{{ $company->visit_count }}</span>
                                </td>
                                <td>
                                    @php
                                        $frequency = $company->visit_count / $totalVisitors * 100;
                                    @endphp
                                    <div class="progress" style="height: 10px;">
                                        <div class="progress-bar bg-info" role="progressbar" 
                                             style="width: {{ $frequency }}%">
                                        </div>
                                    </div>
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

<!-- Detailed Visitor List -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detailed Visitor List</h5>
        <div>
            <form action="{{ route('office-holder.reports.export.visitor') }}" method="POST" class="d-inline">
                @csrf
                <input type="hidden" name="date_from" value="{{ request('date_from', date('Y-m-01')) }}">
                <input type="hidden" name="date_to" value="{{ request('date_to', date('Y-m-d')) }}">
                <input type="hidden" name="status" value="{{ request('status') }}">
                <input type="hidden" name="visit_type" value="{{ request('visit_type') }}">
                <button type="submit" class="btn btn-sm btn-success">
                    <i class="fas fa-download me-1"></i> Export CSV
                </button>
            </form>
        </div>
    </div>
    <div class="card-body">
        @if($visitors->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Company</th>
                        <th>Visit Type</th>
                        <th>Status</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Wait Time</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($visitors as $visitor)
                    <tr>
                        <td>
                            <strong>{{ $visitor->full_name }}</strong>
                            <br>
                            <small class="text-muted">{{ $visitor->phone }}</small>
                        </td>
                        <td>{{ $visitor->company ?? 'N/A' }}</td>
                        <td>{!! $visitor->visit_type_badge !!}</td>
                        <td>{!! $visitor->status_badge !!}</td>
                        <td>
                            @if($visitor->check_in_time)
                                {{ $visitor->check_in_time->format('M d, h:i A') }}
                            @else
                                <span class="text-muted">Not checked in</span>
                            @endif
                        </td>
                        <td>
                            @if($visitor->check_out_time)
                                {{ $visitor->check_out_time->format('M d, h:i A') }}
                            @else
                                <span class="text-muted">Not checked out</span>
                            @endif
                        </td>
                        <td>
                            @if($visitor->waiting_time_minutes)
                                <span class="badge {{ $visitor->waiting_time_minutes > 30 ? 'bg-warning' : 'bg-info' }}">
                                    {{ $visitor->waiting_time }}
                                </span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            @if($visitor->duration_minutes)
                                <span class="badge bg-success">{{ $visitor->duration }}</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $visitors->links() }}
        </div>
        
        @else
        <div class="text-center py-4">
            <i class="fas fa-users fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No visitors found</h5>
            <p class="text-muted">Try adjusting your filters or check back later.</p>
        </div>
        @endif
    </div>
</div>
@endsection