@extends('layouts.app')

@section('title', 'All Visitors - VMS')

@section('page-title', 'All Visitors')
@section('page-description', 'Manage and view all visitor records')

@section('header-actions')
<div class="d-flex align-items-center gap-2">
    <a href="{{ route('admin.visitors.index') }}" class="btn btn-outline-primary btn-sm">
        <i class="fas fa-sync-alt me-1"></i> Refresh
    </a>
    <a href="{{ route('admin.visitors.export') }}" class="btn btn-success btn-sm">
        <i class="fas fa-file-export me-1"></i> Export CSV
    </a>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Filters Card -->
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Filters</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.visitors.index') }}">
                    <!-- Search -->
                    <div class="mb-3">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Name, email, phone..." 
                               value="{{ request('search') }}">
                    </div>
                    
                    <!-- Status Filter -->
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>
                                Scheduled ({{ $statuses['scheduled'] }})
                            </option>
                            <option value="waiting" {{ request('status') == 'waiting' ? 'selected' : '' }}>
                                Waiting ({{ $statuses['waiting'] }})
                            </option>
                            <option value="checked_in" {{ request('status') == 'checked_in' ? 'selected' : '' }}>
                                Checked In ({{ $statuses['checked_in'] }})
                            </option>
                            <option value="in_meeting" {{ request('status') == 'in_meeting' ? 'selected' : '' }}>
                                In Meeting ({{ $statuses['in_meeting'] }})
                            </option>
                            <option value="checked_out" {{ request('status') == 'checked_out' ? 'selected' : '' }}>
                                Checked Out ({{ $statuses['checked_out'] }})
                            </option>
                            <option value="no_show" {{ request('status') == 'no_show' ? 'selected' : '' }}>
                                No Show ({{ $statuses['no_show'] }})
                            </option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                Cancelled ({{ $statuses['cancelled'] }})
                            </option>
                        </select>
                    </div>
                    
                    <!-- Visit Type Filter -->
                    <div class="mb-3">
                        <label class="form-label">Visit Type</label>
                        <select name="visit_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="official" {{ request('visit_type') == 'official' ? 'selected' : '' }}>
                                Official ({{ $visitTypes['official'] }})
                            </option>
                            <option value="personal" {{ request('visit_type') == 'personal' ? 'selected' : '' }}>
                                Personal ({{ $visitTypes['personal'] }})
                            </option>
                        </select>
                    </div>
                    
                    <!-- Office Holder Filter -->
                    <div class="mb-3">
                        <label class="form-label">Office Holder</label>
                        <select name="user_id" class="form-select">
                            <option value="">All Office Holders</option>
                            @foreach($officeHolders as $holder)
                            <option value="{{ $holder->id }}" {{ request('user_id') == $holder->id ? 'selected' : '' }}>
                                {{ $holder->full_title }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Date Range -->
                    <div class="mb-3">
                        <label class="form-label">Date Range</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="date" name="date_from" class="form-control" 
                                       value="{{ request('date_from') }}" placeholder="From">
                            </div>
                            <div class="col-6">
                                <input type="date" name="date_to" class="form-control" 
                                       value="{{ request('date_to') }}" placeholder="To">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sort Options -->
                    <div class="mb-3">
                        <label class="form-label">Sort By</label>
                        <select name="sort_by" class="form-select">
                            <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>
                                Created Date
                            </option>
                            <option value="check_in_time" {{ request('sort_by') == 'check_in_time' ? 'selected' : '' }}>
                                Check-in Time
                            </option>
                            <option value="full_name" {{ request('sort_by') == 'full_name' ? 'selected' : '' }}>
                                Name
                            </option>
                        </select>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-1"></i> Apply Filters
                        </button>
                        <a href="{{ route('admin.visitors.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Clear Filters
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">Quick Stats</h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between px-0">
                        <span>Total Visitors</span>
                        <strong>{{ $visitors->total() }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0">
                        <span>On This Page</span>
                        <strong>{{ $visitors->count() }}</strong>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0">
                        <span>Active Visitors</span>
                        <span class="badge bg-primary">
                            {{ $statuses['waiting'] + $statuses['checked_in'] + $statuses['in_meeting'] }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Table -->
    <div class="col-md-9">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Visitor Records</h5>
                <div class="d-flex align-items-center gap-2">
                    <form id="bulkForm" method="POST" action="{{ route('admin.visitors.bulk-update') }}" class="d-flex gap-2">
                        @csrf
                        <input type="hidden" name="visitor_ids" id="bulkVisitorIds">
                        <select name="status" class="form-select form-select-sm" style="width: auto;">
                            <option value="">Bulk Action</option>
                            <option value="checked_out">Mark as Checked Out</option>
                            <option value="cancelled">Mark as Cancelled</option>
                            <option value="no_show">Mark as No Show</option>
                        </select>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="submitBulkForm()">
                            Apply
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card-body">
                @if($visitors->count() > 0)
                <div class="table-responsive">
                    <form id="visitorSelectionForm">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="40">
                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                </th>
                                <th>Visitor</th>
                                <th>To See</th>
                                <th>Check-in</th>
                                <th>Status</th>
                                <th>Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($visitors as $visitor)
                            <tr>
                                <td>
                                    <input type="checkbox" name="visitor_ids[]" value="{{ $visitor->id }}" 
                                           class="form-check-input visitor-checkbox">
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $visitor->full_name }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $visitor->company }}
                                            @if($visitor->phone)
                                            • {{ $visitor->phone }}
                                            @endif
                                        </small>
                                        <br>
                                        <small class="text-muted">
                                            Code: <strong>{{ $visitor->visitor_code }}</strong>
                                            @if($visitor->visitor_tag_number)
                                            • Tag: {{ $visitor->visitor_tag_number }}
                                            @endif
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    @if($visitor->officeHolder)
                                    <div>
                                        <strong>{{ $visitor->officeHolder->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $visitor->officeHolder->department }}</small>
                                    </div>
                                    @else
                                    <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($visitor->check_in_time)
                                    <div>
                                        <strong>{{ $visitor->check_in_time->format('h:i A') }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $visitor->check_in_time->format('M d, Y') }}</small>
                                    </div>
                                    @elseif($visitor->scheduled_time)
                                    <div>
                                        <strong>Scheduled:</strong>
                                        <br>
                                        <small class="text-muted">{{ $visitor->scheduled_time->format('M d, h:i A') }}</small>
                                    </div>
                                    @else
                                    <span class="text-muted">Not scheduled</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'scheduled' => 'info',
                                            'waiting' => 'warning',
                                            'checked_in' => 'primary',
                                            'in_meeting' => 'success',
                                            'checked_out' => 'secondary',
                                            'no_show' => 'danger',
                                            'cancelled' => 'dark'
                                        ];
                                        $statusColor = $statusColors[$visitor->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $statusColor }}">
                                        {{ ucwords(str_replace('_', ' ', $visitor->status)) }}
                                    </span>
                                    @if($visitor->waiting_time_minutes && $visitor->waiting_time_minutes > 30)
                                    <br>
                                    <small class="text-danger">Waiting: {{ $visitor->waiting_time }}</small>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $typeColors = [
                                            'official' => 'primary',
                                            'personal' => 'info'
                                        ];
                                        $typeColor = $typeColors[$visitor->visit_type] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $typeColor }}">
                                        {{ ucfirst($visitor->visit_type) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.visitors.show', $visitor->id) }}" 
                                           class="btn btn-outline-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.visitors.edit', $visitor->id) }}" 
                                           class="btn btn-outline-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if(in_array($visitor->status, ['checked_out', 'cancelled', 'no_show']))
                                        <button type="button" class="btn btn-outline-danger" 
                                                title="Delete" onclick="confirmDelete({{ $visitor->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </form>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <div class="text-muted">
                        <i class="fas fa-info-circle me-2"></i>
                        Showing <strong>{{ $visitors->firstItem() }}</strong> to 
                        <strong>{{ $visitors->lastItem() }}</strong> of 
                        <strong>{{ $visitors->total() }}</strong> entries
                    </div>
                    <div>
                        {{ $visitors->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No visitors found</h5>
                    <p class="text-muted">Try adjusting your filters or check back later.</p>
                    <a href="{{ route('admin.visitors.index') }}" class="btn btn-primary">
                        <i class="fas fa-redo me-1"></i> Clear Filters
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Delete Form -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
    // Bulk selection
    document.getElementById('selectAll').addEventListener('change', function(e) {
        const checkboxes = document.querySelectorAll('.visitor-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = e.target.checked;
        });
        updateBulkButton();
    });
    
    // Update bulk button state
    document.querySelectorAll('.visitor-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkButton);
    });
    
    function updateBulkButton() {
        const checkedCount = document.querySelectorAll('.visitor-checkbox:checked').length;
        const bulkButton = document.querySelector('#bulkButton');
        if (bulkButton) {
            bulkButton.disabled = checkedCount === 0;
            bulkButton.textContent = checkedCount > 0 ? 
                `Apply to ${checkedCount} visitor(s)` : 'Bulk Action';
        }
    }
    
    // Submit bulk form
    function submitBulkForm() {
        const form = document.getElementById('bulkForm');
        const statusSelect = form.querySelector('select[name="status"]');
        const visitorIdsInput = document.getElementById('bulkVisitorIds');
        
        if (!statusSelect.value) {
            alert('Please select a bulk action.');
            return;
        }
        
        const checkedBoxes = document.querySelectorAll('.visitor-checkbox:checked');
        if (checkedBoxes.length === 0) {
            alert('Please select at least one visitor.');
            return;
        }
        
        const ids = Array.from(checkedBoxes).map(cb => cb.value);
        visitorIdsInput.value = JSON.stringify(ids);
        
        if (confirm(`Apply "${statusSelect.options[statusSelect.selectedIndex].text}" to ${ids.length} visitor(s)?`)) {
            form.submit();
        }
    }
    
    // Confirm delete
    function confirmDelete(visitorId) {
        if (confirm('Are you sure you want to delete this visitor record? This action cannot be undone.')) {
            const form = document.getElementById('deleteForm');
            form.action = `/admin/visitors/${visitorId}`;
            form.submit();
        }
    }
    
    // Auto-refresh page every 60 seconds if there are active visitors
    @if($statuses['waiting'] + $statuses['checked_in'] + $statuses['in_meeting'] > 0)
    setTimeout(function() {
        window.location.reload();
    }, 60000); // 60 seconds
    @endif
</script>

<style>
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #666;
        background-color: #f8f9fa;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .btn-group-sm > .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.4em 0.75em;
        font-weight: 600;
        letter-spacing: 0.3px;
    }
    
    /* Status badge colors */
    .badge.bg-info { background-color: #17a2b8 !important; }
    .badge.bg-warning { background-color: #ffc107 !important; color: #000 !important; }
    .badge.bg-primary { background-color: #0d6efd !important; }
    .badge.bg-success { background-color: #198754 !important; }
    .badge.bg-secondary { background-color: #6c757d !important; }
    .badge.bg-danger { background-color: #dc3545 !important; }
    .badge.bg-dark { background-color: #212529 !important; }
    
    /* Enhanced Pagination Styling */
    .pagination {
        margin-bottom: 0;
        gap: 5px;
    }
    
    .pagination .page-item {
        margin: 0 2px;
    }
    
    .pagination .page-link {
        border-radius: 8px;
        padding: 8px 14px;
        font-weight: 500;
        color: #6c757d;
        border: 1px solid #dee2e6;
        transition: all 0.2s ease;
    }
    
    .pagination .page-link:hover {
        background-color: #f8f9fa;
        color: #495057;
        border-color: #adb5bd;
        transform: translateY(-1px);
    }
    
    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
        color: white;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
    }
    
    .pagination .page-item.disabled .page-link {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        color: #adb5bd;
        cursor: not-allowed;
    }
    
    .pagination .page-link:focus {
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        outline: none;
    }
    
    /* Responsive pagination info text */
    @media (max-width: 768px) {
        .d-flex.justify-content-between.align-items-center {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
    }
</style>
@endsection