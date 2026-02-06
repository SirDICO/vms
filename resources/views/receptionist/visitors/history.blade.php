@extends('layouts.app')

@section('title', 'Visitor History - VMS')

@section('page-title', 'Visitor History')
@section('page-description', 'Historical visitor records and analytics')

@section('header-actions')
    <div class="d-flex">
        <a href="{{ route('receptionist.dashboard') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
        </a>
        <button type="button" class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#exportModal">
            <i class="fas fa-file-export me-2"></i> Export
        </button>
        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#analyticsModal">
            <i class="fas fa-chart-bar me-2"></i> Analytics
        </button>
    </div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-6 mb-3">
                <div class="card stat-card bg-primary text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h2 class="stat-number">{{ number_format($totalVisitors) }}</h2>
                        <p class="stat-label">Total Visitors</p>
                        <small class="opacity-75">
                            {{ $startDate->format('M d') }} - {{ $endDate->format('M d, Y') }}
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-6 mb-3">
                <div class="card stat-card bg-success text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h2 class="stat-number">
                            @if($avgDuration)
                                {{ number_format($avgDuration) }}m
                            @else
                                N/A
                            @endif
                        </h2>
                        <p class="stat-label">Avg Duration</p>
                        <small class="opacity-75">Per visit</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-6 mb-3">
                <div class="card stat-card bg-info text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <h2 class="stat-number">
                            @if($totalDuration)
                                {{ floor($totalDuration / 60) }}h
                            @else
                                0h
                            @endif
                        </h2>
                        <p class="stat-label">Total Hours</p>
                        <small class="opacity-75">All visits combined</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-6 mb-3">
                <div class="card stat-card bg-warning text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <h2 class="stat-number">{{ count($statusCounts) }}</h2>
                        <p class="stat-label">Status Types</p>
                        <small class="opacity-75">Unique statuses</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Distribution -->
        @if(count($statusCounts) > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-pie me-2"></i> Status Distribution
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($statusCounts as $status => $count)
                            <div class="col-md-2 col-4 mb-3">
                                <div class="text-center">
                                    <div class="mb-2">
                                        @php
                                            $badgeClass = [
                                                'waiting' => 'bg-warning',
                                                'in_meeting' => 'bg-success',
                                                'checked_in' => 'bg-primary',
                                                'checked_out' => 'bg-info',
                                                'cancelled' => 'bg-danger',
                                                'scheduled' => 'bg-secondary',
                                            ][$status] ?? 'bg-light text-dark';
                                        @endphp
                                        <span class="badge {{ $badgeClass }} p-3" style="font-size: 1.1rem;">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </div>
                                    <h4 class="mb-1">{{ $count }}</h4>
                                    <small class="text-muted">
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
        @endif

        <!-- Filters Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-filter me-2"></i> Filters
                </h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('receptionist.visitor-history') }}" id="filterForm">
                    <div class="row g-3">
                        <!-- Date Range -->
                        <div class="col-md-6">
                            <label class="form-label">Date Range</label>
                            <div class="row g-2">
                                <div class="col">
                                    <input type="date" class="form-control" name="date_from" 
                                           value="{{ request('date_from', $defaultStartDate->format('Y-m-d')) }}"
                                           max="{{ date('Y-m-d') }}">
                                </div>
                                <div class="col">
                                    <input type="date" class="form-control" name="date_to" 
                                           value="{{ request('date_to', $defaultEndDate->format('Y-m-d')) }}"
                                           max="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Status Filter -->
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <div class="d-flex flex-wrap gap-2">
                                @php
                                    $selectedStatuses = request()->has('status') && request()->status !== 'all' 
                                        ? explode(',', request()->status) 
                                        : [];
                                @endphp
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input status-filter" type="checkbox" value="all" 
                                           id="status_all" {{ empty($selectedStatuses) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_all">
                                        <span class="badge bg-light text-dark">All Status</span>
                                    </label>
                                </div>
                                @foreach(['waiting', 'in_meeting', 'checked_out', 'cancelled', 'scheduled'] as $status)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input status-filter" type="checkbox" value="{{ $status }}" 
                                           id="status_{{ $status }}" {{ in_array($status, $selectedStatuses) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_{{ $status }}">
                                        @php
                                            $badgeClass = [
                                                'waiting' => 'bg-warning',
                                                'in_meeting' => 'bg-success',
                                                'checked_out' => 'bg-info',
                                                'cancelled' => 'bg-danger',
                                                'scheduled' => 'bg-secondary',
                                            ][$status] ?? 'bg-light text-dark';
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Office Holder Filter -->
                        <div class="col-md-4">
                            <label class="form-label">Office Holder</label>
                            <select class="form-select" name="office_holder_id">
                                <option value="all">All Office Holders</option>
                                @foreach($officeHolders as $holder)
                                    <option value="{{ $holder->id }}" {{ request('office_holder_id') == $holder->id ? 'selected' : '' }}>
                                        {{ $holder->name }} ({{ $holder->department }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Visit Type Filter -->
                        <div class="col-md-4">
                            <label class="form-label">Visit Type</label>
                            <select class="form-select" name="visit_type">
                                <option value="all">All Types</option>
                                <option value="official" {{ request('visit_type') == 'official' ? 'selected' : '' }}>Official</option>
                                <option value="personal" {{ request('visit_type') == 'personal' ? 'selected' : '' }}>Personal</option>
                            </select>
                        </div>
                        
                        <!-- Duration Filter -->
                        <div class="col-md-4">
                            <label class="form-label">Visit Duration</label>
                            <select class="form-select" name="duration_filter">
                                <option value="">All Durations</option>
                                <option value="short" {{ request('duration_filter') == 'short' ? 'selected' : '' }}>Short (< 30 min)</option>
                                <option value="medium" {{ request('duration_filter') == 'medium' ? 'selected' : '' }}>Medium (30-120 min)</option>
                                <option value="long" {{ request('duration_filter') == 'long' ? 'selected' : '' }}>Long (> 120 min)</option>
                            </select>
                        </div>
                        
                        <!-- Search -->
                        <div class="col-md-12">
                            <label class="form-label">Search</label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" 
                                       value="{{ request('search') }}" 
                                       placeholder="Search by name, phone, company, tag, purpose...">
                                <button class="btn btn-outline-secondary" type="button" onclick="clearFilters()">
                                    <i class="fas fa-times"></i>
                                </button>
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search me-2"></i> Apply Filters
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <input type="hidden" name="status" id="statusInput" value="{{ request('status', 'all') }}">
                </form>
            </div>
        </div>

        <!-- Visitors Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i> Visitor History
                    <span class="badge bg-primary ms-2">{{ number_format($visitors->total()) }}</span>
                </h5>
                <div>
                    <small class="text-muted me-3">
                        Showing {{ $visitors->firstItem() }} to {{ $visitors->lastItem() }} of {{ $visitors->total() }}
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
                                <th>Check-out Time</th>
                                <th>Status</th>
                                <th>Duration</th>
                                <th>Visit Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($visitors as $visitor)
                            <tr class="
                                @if($visitor->status === 'cancelled') table-danger 
                                @elseif($visitor->status === 'waiting' && $visitor->waiting_time_minutes > 30) table-warning
                                @elseif($visitor->status === 'in_meeting') table-success
                                @elseif($visitor->status === 'checked_out') table-info
                                @endif
                            ">
                                <td>
                                    <div class="d-flex align-items-start">
                                        @if($visitor->live_image_path && Storage::exists($visitor->live_image_path))
                                            <img src="{{ Storage::url($visitor->live_image_path) }}" 
                                                 alt="{{ $visitor->full_name }}" 
                                                 class="rounded-circle me-3" 
                                                 width="40" height="40"
                                                 style="object-fit: cover;"
                                                 onerror="this.style.display='none'">
                                        @endif
                                        <div>
                                            <strong>{{ $visitor->full_name }}</strong>
                                            <div class="small text-muted">
                                                {{ $visitor->company }}
                                            </div>
                                            <div class="small">
                                                <span class="badge bg-light text-dark">{{ $visitor->visitor_code }}</span>
                                                <span class="badge bg-secondary">{{ $visitor->visitor_tag_number }}</span>
                                            </div>
                                            <small class="text-muted">{{ $visitor->phone }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $visitor->officeHolder->name ?? 'N/A' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $visitor->officeHolder->department ?? '' }}</small>
                                </td>
                                <td>
                                    @if($visitor->check_in_time)
                                        {{ $visitor->check_in_time->format('M d, Y h:i A') }}
                                        <br>
                                        <small class="text-muted">
                                            By: {{ $visitor->checkInBy->name ?? 'System' }}
                                        </small>
                                    @else
                                        <span class="text-muted">Not checked in</span>
                                    @endif
                                </td>
                                <td>
                                    @if($visitor->check_out_time)
                                        {{ $visitor->check_out_time->format('M d, Y h:i A') }}
                                        <br>
                                        <small class="text-muted">
                                            By: {{ $visitor->checkOutBy->name ?? 'System' }}
                                        </small>
                                    @else
                                        <span class="text-muted">Not checked out</span>
                                    @endif
                                </td>
                                <td>
                                    {!! $visitor->status_badge !!}
                                    @if($visitor->status === 'waiting' && $visitor->waiting_time_minutes > 30)
                                        <br>
                                        <small class="text-danger">
                                            <i class="fas fa-exclamation-triangle"></i> {{ $visitor->waiting_time }}
                                        </small>
                                    @elseif($visitor->status === 'in_meeting')
                                        <br>
                                        <small class="text-success">
                                            <i class="fas fa-clock"></i> {{ $visitor->meeting_duration }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($visitor->duration_minutes)
                                        <strong>{{ $visitor->duration }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $visitor->duration_minutes }} minutes
                                        </small>
                                    @elseif($visitor->status === 'checked_out')
                                        <span class="text-muted">Not recorded</span>
                                    @else
                                        <span class="text-muted">In progress</span>
                                    @endif
                                </td>
                                <td>
                                    {!! $visitor->visit_type_badge !!}
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <!-- View Details -->
                                        <a href="{{ route('receptionist.visitor.show', $visitor->id) }}" 
                                           class="btn btn-outline-primary"
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <!-- Quick Actions -->
                                        @if(in_array($visitor->status, ['waiting', 'in_meeting', 'checked_in']))
                                            <button type="button" class="btn btn-outline-warning"
                                                    onclick="checkoutVisitor({{ $visitor->id }}, '{{ route('receptionist.visitor.checkout', $visitor->id) }}')"
                                                    title="Checkout Visitor">
                                                <i class="fas fa-sign-out-alt"></i>
                                            </button>
                                        @endif
                                        
                                        @if($visitor->status === 'waiting')
                                            <button type="button" class="btn btn-outline-success"
                                                    onclick="startMeeting({{ $visitor->id }}, '{{ route('receptionist.visitor.start-meeting', $visitor->id) }}')"
                                                    title="Start Meeting">
                                                <i class="fas fa-handshake"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $visitors->withQueryString()->links() }}
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-history fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No visitor history found</h5>
                    <p class="text-muted mb-4">
                        @if(request()->hasAny(['date_from', 'date_to', 'status', 'office_holder_id', 'search', 'visit_type', 'duration_filter']))
                            No visitors match your current filters. Try adjusting your search criteria.
                        @else
                            No visitor records found for the selected date range.
                        @endif
                    </p>
                    @if(request()->hasAny(['date_from', 'date_to', 'status', 'office_holder_id', 'search', 'visit_type', 'duration_filter']))
                        <button type="button" class="btn btn-primary" onclick="clearFilters()">
                            <i class="fas fa-filter me-2"></i> Clear All Filters
                        </button>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-file-export me-2"></i>
                    Export Visitor History
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Export visitor history with current filters applied.</p>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <div>
                        <strong>Export Details:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Date Range: {{ $startDate->format('M d, Y') }} to {{ $endDate->format('M d, Y') }}</li>
                            <li>Total Records: {{ number_format($totalVisitors) }}</li>
                            @if(request()->has('status') && request()->status !== 'all')
                                <li>Status: {{ ucfirst(str_replace(',', ', ', request()->status)) }}</li>
                            @endif
                        </ul>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Export Format</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="exportFormat" id="formatCsv" value="csv" checked>
                        <label class="form-check-label" for="formatCsv">
                            <i class="fas fa-file-csv me-2"></i> CSV (Comma Separated Values)
                        </label>
                    </div>
                    <small class="text-muted">CSV format is compatible with Excel, Google Sheets, and other spreadsheet software.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="{{ route('receptionist.visitor-history.export', request()->query()) }}" 
                   class="btn btn-success" id="exportButton">
                    <i class="fas fa-download me-2"></i> Export Data
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Analytics Modal -->
<div class="modal fade" id="analyticsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-chart-bar me-2"></i>
                    Visitor Analytics
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">Visit Statistics</h6>
                                <table class="table table-sm">
                                    <tr>
                                        <td>Total Visitors:</td>
                                        <td class="text-end"><strong>{{ number_format($totalVisitors) }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Average Duration:</td>
                                        <td class="text-end">
                                            <strong>
                                                @if($avgDuration)
                                                    {{ number_format($avgDuration) }} minutes
                                                @else
                                                    N/A
                                                @endif
                                            </strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Total Hours:</td>
                                        <td class="text-end">
                                            <strong>
                                                @if($totalDuration)
                                                    {{ number_format($totalDuration / 60, 1) }} hours
                                                @else
                                                    0 hours
                                                @endif
                                            </strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Date Range:</td>
                                        <td class="text-end">
                                            <strong>{{ $startDate->format('M d') }} - {{ $endDate->format('M d, Y') }}</strong>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">Status Breakdown</h6>
                                @if(count($statusCounts) > 0)
                                    <div class="mt-3">
                                        @foreach($statusCounts as $status => $count)
                                            @php
                                                $percentage = ($count / $totalVisitors) * 100;
                                                $color = [
                                                    'waiting' => 'warning',
                                                    'in_meeting' => 'success',
                                                    'checked_out' => 'info',
                                                    'cancelled' => 'danger',
                                                    'scheduled' => 'secondary',
                                                ][$status] ?? 'light';
                                            @endphp
                                            <div class="mb-2">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span>
                                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                                    </span>
                                                    <span>{{ $count }} ({{ number_format($percentage, 1) }}%)</span>
                                                </div>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar bg-{{ $color }}" 
                                                         style="width: {{ $percentage }}%"></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted text-center my-4">No status data available</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">Quick Insights</h6>
                                <div class="row">
                                    <div class="col-md-4 text-center">
                                        <div class="p-3">
                                            <i class="fas fa-user-clock fa-2x text-primary mb-2"></i>
                                            <h5>
                                                @if(isset($statusCounts['waiting']))
                                                    {{ $statusCounts['waiting'] }}
                                                @else
                                                    0
                                                @endif
                                            </h5>
                                            <small class="text-muted">Total Waiting</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="p-3">
                                            <i class="fas fa-handshake fa-2x text-success mb-2"></i>
                                            <h5>
                                                @if(isset($statusCounts['in_meeting']))
                                                    {{ $statusCounts['in_meeting'] }}
                                                @else
                                                    0
                                                @endif
                                            </h5>
                                            <small class="text-muted">Total Meetings</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="p-3">
                                            <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                                            <h5>
                                                @if(isset($statusCounts['cancelled']))
                                                    {{ $statusCounts['cancelled'] }}
                                                @else
                                                    0
                                                @endif
                                            </h5>
                                            <small class="text-muted">Cancelled Visits</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table-success {
        background-color: rgba(39, 174, 96, 0.05);
    }
    
    .table-warning {
        background-color: rgba(243, 156, 18, 0.05);
    }
    
    .table-info {
        background-color: rgba(52, 152, 219, 0.05);
    }
    
    .table-danger {
        background-color: rgba(231, 76, 60, 0.05);
    }
    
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
    
    .progress {
        background-color: #e9ecef;
        border-radius: 4px;
    }
    
    .progress-bar {
        border-radius: 4px;
    }
    
    .form-check-inline {
        margin-right: 0.5rem;
    }
    
    .form-check-input:checked + .form-check-label .badge {
        box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.5);
    }
</style>
@endpush

@push('scripts')
<script>
    // Handle status filter checkboxes
    $(document).ready(function() {
        // Update hidden input when checkboxes change
        $('.status-filter').change(function() {
            updateStatusFilter();
        });
        
        // Auto-submit form when certain filters change
        $('select[name="office_holder_id"], select[name="visit_type"], select[name="duration_filter"]').change(function() {
            updateStatusFilter();
            $('#filterForm').submit();
        });
        
        // Initialize status filter
        updateStatusFilter();
    });
    
    function updateStatusFilter() {
        const selectedStatuses = [];
        
        // If "all" is checked, clear other selections
        if ($('#status_all').is(':checked')) {
            $('.status-filter').not('#status_all').prop('checked', false);
            $('#statusInput').val('all');
            return;
        }
        
        // Collect selected statuses
        $('.status-filter:checked').not('#status_all').each(function() {
            selectedStatuses.push($(this).val());
        });
        
        // If nothing is selected, default to "all"
        if (selectedStatuses.length === 0) {
            $('#status_all').prop('checked', true);
            $('#statusInput').val('all');
        } else {
            $('#statusInput').val(selectedStatuses.join(','));
        }
    }
    
    function clearFilters() {
        // Reset form to default values
        $('#filterForm')[0].reset();
        
        // Set default dates
        $('input[name="date_from"]').val('{{ $defaultStartDate->format("Y-m-d") }}');
        $('input[name="date_to"]').val('{{ $defaultEndDate->format("Y-m-d") }}');
        
        // Reset status to "all"
        $('.status-filter').prop('checked', false);
        $('#status_all').prop('checked', true);
        
        // Submit form
        $('#filterForm').submit();
    }
    
    function checkoutVisitor(visitorId, url) {
        const reason = prompt('Enter checkout notes (optional):');
        
        $.ajax({
            url: url,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                reason: reason || ''
            },
            success: function(data) {
                alert('Visitor checked out successfully!');
                location.reload();
            },
            error: function(xhr) {
                alert('Failed to checkout visitor: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }
    
    function startMeeting(visitorId, url) {
        if (!confirm('Mark meeting as started?')) return;
        
        $.ajax({
            url: url,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(data) {
                alert('Meeting started! Visitor is now in meeting.');
                location.reload();
            },
            error: function(xhr) {
                alert('Failed to start meeting: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }
    
    // Update export button with current filters
    $(document).ready(function() {
        $('#exportButton').on('click', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            $('#exportModal').modal('hide');
            
            // Show loading indicator
            const originalText = $('#exportButton').html();
            $('#exportButton').html('<i class="fas fa-spinner fa-spin me-2"></i>Preparing...');
            $('#exportButton').prop('disabled', true);
            
            // Show download progress
            setTimeout(() => {
                $('#exportButton').html('<i class="fas fa-check me-2"></i>Ready!');
                setTimeout(() => {
                    window.location.href = url;
                    $('#exportButton').html(originalText);
                    $('#exportButton').prop('disabled', false);
                }, 500);
            }, 1000);
        });
    });
</script>
@endpush