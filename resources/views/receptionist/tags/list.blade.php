@extends('layouts.app')

@section('title', 'All Tags - VMS')

@section('page-title', 'All Tags')
@section('page-description', 'Complete list of registered visitor tags')

@section('header-actions')
    <div class="d-flex">
        <a href="{{ route('receptionist.tags.index') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
        </a>
        <button type="button" class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#registerTagModal">
            <i class="fas fa-plus-circle me-2"></i> Register Tag
        </button>
        <a href="{{ route('receptionist.tags.export', request()->query()) }}" class="btn btn-primary">
            <i class="fas fa-download me-2"></i> Export CSV
        </a>
    </div>
@endsection

@section('content')
<!-- Search and Filter Section -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-filter me-2"></i> Search & Filter Tags
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('receptionist.tags.list') }}" id="filterForm">
            <div class="row g-3">
                <!-- Search -->
                <div class="col-md-3">
                    <label class="form-label">Search</label>
                    <input type="text" class="form-control" name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Tag number, visitor name...">
                </div>
                
                <!-- Status Filter -->
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="issued" {{ request('status') == 'issued' ? 'selected' : '' }}>Issued</option>
                        <option value="lost" {{ request('status') == 'lost' ? 'selected' : '' }}>Lost</option>
                        <option value="damaged" {{ request('status') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                        <option value="retired" {{ request('status') == 'retired' ? 'selected' : '' }}>Retired</option>
                    </select>
                </div>
                
                <!-- Color Filter -->
                <div class="col-md-2">
                    <label class="form-label">Color</label>
                    <select class="form-select" name="color">
                        <option value="all" {{ request('color') == 'all' ? 'selected' : '' }}>All Colors</option>
                        @foreach($colors as $color)
                            <option value="{{ $color }}" {{ request('color') == $color ? 'selected' : '' }}>
                                {{ ucfirst($color) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Usage Filter -->
                <div class="col-md-2">
                    <label class="form-label">Usage</label>
                    <select class="form-select" name="usage">
                        <option value="" {{ request('usage') == '' ? 'selected' : '' }}>All Usage</option>
                        <option value="frequent" {{ request('usage') == 'frequent' ? 'selected' : '' }}>Frequent (50+)</option>
                        <option value="normal" {{ request('usage') == 'normal' ? 'selected' : '' }}>Normal (10-50)</option>
                        <option value="rare" {{ request('usage') == 'rare' ? 'selected' : '' }}>Rare (&lt;10)</option>
                    </select>
                </div>
                
                <!-- Active Filter -->
                <div class="col-md-2">
                    <label class="form-label">Active Status</label>
                    <select class="form-select" name="active">
                        <option value="" {{ request('active') == '' ? 'selected' : '' }}>All</option>
                        <option value="active" {{ request('active') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('active') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                
                <!-- Action Buttons -->
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            
            <!-- Date Range Filter -->
            <div class="row g-3 mt-2">
                <div class="col-md-3">
                    <label class="form-label">Last Issued From</label>
                    <input type="date" class="form-control" name="last_issued_from" 
                           value="{{ request('last_issued_from') }}">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Last Issued To</label>
                    <input type="date" class="form-control" name="last_issued_to" 
                           value="{{ request('last_issued_to') }}">
                </div>
                
                <div class="col-md-6 d-flex align-items-end">
                    <a href="{{ route('receptionist.tags.list') }}" class="btn btn-secondary">
                        <i class="fas fa-redo me-1"></i> Reset Filters
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tags List -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-tags me-2"></i> 
            Tags List 
            <span class="badge bg-primary">{{ $tags->total() }} total</span>
        </h5>
        <div>
            <button class="btn btn-sm btn-outline-primary" onclick="toggleView()">
                <i class="fas fa-th" id="viewIcon"></i> <span id="viewText">Grid View</span>
            </button>
        </div>
    </div>
    <div class="card-body">
        @if($tags->count() > 0)
            <!-- Table View (Default) -->
            <div id="tableView">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tag Number</th>
                                <th>Status</th>
                                <th>Color</th>
                                <th>Current Visitor</th>
                                <th>Last Used</th>
                                <th>Usage Count</th>
                                <th>Active</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tags as $tag)
                            <tr id="tag-row-{{ $tag->id }}">
                                <td>
                                    <strong class="text-primary">{{ $tag->tag_number }}</strong>
                                    @if($tag->notes)
                                        <i class="fas fa-sticky-note text-muted ms-1" 
                                           data-bs-toggle="tooltip" 
                                           title="{{ $tag->notes }}"></i>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ 
                                        $tag->status === 'available' ? 'success' : 
                                        ($tag->status === 'issued' ? 'primary' : 
                                        ($tag->status === 'lost' ? 'danger' : 
                                        ($tag->status === 'damaged' ? 'warning' : 'secondary'))) 
                                    }}">
                                        {{ ucfirst($tag->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($tag->color)
                                        <span class="d-flex align-items-center">
                                            <span class="color-dot me-2" style="background-color: {{ $tag->color }};"></span>
                                            {{ ucfirst($tag->color) }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($tag->currentVisitor)
                                        <div>
                                            <strong>{{ $tag->currentVisitor->full_name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $tag->currentVisitor->visitor_code }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($tag->last_issued_at)
                                        {{ $tag->last_issued_at->format('M d, Y') }}
                                        <br>
                                        <small class="text-muted">{{ $tag->last_issued_at->diffForHumans() }}</small>
                                    @else
                                        <span class="text-muted">Never</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $tag->usage_count }}</span>
                                </td>
                                <td>
                                    @if($tag->is_active)
                                        <i class="fas fa-check-circle text-success"></i>
                                    @else
                                        <i class="fas fa-times-circle text-danger"></i>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('receptionist.tags.show', $tag->id) }}" 
                                           class="btn btn-outline-primary" 
                                           data-bs-toggle="tooltip" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <button type="button" 
                                                class="btn btn-outline-info" 
                                                onclick="editTag({{ $tag->id }})"
                                                data-bs-toggle="tooltip" 
                                                title="Edit Tag">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        
                                        @if($tag->status === 'issued')
                                            <button type="button" 
                                                    class="btn btn-outline-warning" 
                                                    onclick="returnTagModal({{ $tag->id }})"
                                                    data-bs-toggle="tooltip" 
                                                    title="Return Tag">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        @else
                                            <button type="button" 
                                                    class="btn btn-outline-secondary dropdown-toggle" 
                                                    data-bs-toggle="dropdown"
                                                    title="Change Status">
                                                <i class="fas fa-cog"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                @if($tag->status !== 'available')
                                                    <li>
                                                        <a class="dropdown-item" href="#" 
                                                           onclick="changeStatus({{ $tag->id }}, 'available')">
                                                            <i class="fas fa-check text-success"></i> Mark Available
                                                        </a>
                                                    </li>
                                                @endif
                                                @if($tag->status !== 'damaged')
                                                    <li>
                                                        <a class="dropdown-item" href="#" 
                                                           onclick="changeStatus({{ $tag->id }}, 'damaged')">
                                                            <i class="fas fa-exclamation-triangle text-warning"></i> Mark Damaged
                                                        </a>
                                                    </li>
                                                @endif
                                                @if($tag->status !== 'lost')
                                                    <li>
                                                        <a class="dropdown-item" href="#" 
                                                           onclick="changeStatus({{ $tag->id }}, 'lost')">
                                                            <i class="fas fa-search text-danger"></i> Mark Lost
                                                        </a>
                                                    </li>
                                                @endif
                                                @if($tag->status !== 'retired')
                                                    <li>
                                                        <a class="dropdown-item" href="#" 
                                                           onclick="changeStatus({{ $tag->id }}, 'retired')">
                                                            <i class="fas fa-trash text-secondary"></i> Mark Retired
                                                        </a>
                                                    </li>
                                                @endif
                                            </ul>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Grid View (Hidden by default) -->
            <div id="gridView" style="display: none;">
                <div class="row g-3">
                    @foreach($tags as $tag)
                    <div class="col-md-4 col-lg-3">
                        <div class="card tag-card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="mb-0 text-primary">{{ $tag->tag_number }}</h5>
                                    <span class="badge bg-{{ 
                                        $tag->status === 'available' ? 'success' : 
                                        ($tag->status === 'issued' ? 'primary' : 
                                        ($tag->status === 'lost' ? 'danger' : 
                                        ($tag->status === 'damaged' ? 'warning' : 'secondary'))) 
                                    }}">
                                        {{ ucfirst($tag->status) }}
                                    </span>
                                </div>
                                
                                @if($tag->color)
                                <div class="mb-2">
                                    <span class="color-dot" style="background-color: {{ $tag->color }};"></span>
                                    <small class="text-muted ms-2">{{ ucfirst($tag->color) }}</small>
                                </div>
                                @endif
                                
                                <div class="mb-2">
                                    <small class="text-muted">Usage:</small>
                                    <strong class="ms-2">{{ $tag->usage_count }} times</strong>
                                </div>
                                
                                @if($tag->currentVisitor)
                                <div class="mb-2">
                                    <small class="text-muted">Visitor:</small>
                                    <div class="small"><strong>{{ $tag->currentVisitor->full_name }}</strong></div>
                                </div>
                                @endif
                                
                                <div class="mb-3">
                                    <small class="text-muted">Last Used:</small>
                                    <div class="small">{{ $tag->last_issued_at ? $tag->last_issued_at->diffForHumans() : 'Never' }}</div>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <a href="{{ route('receptionist.tags.show', $tag->id) }}" 
                                       class="btn btn-sm btn-outline-primary flex-fill">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-info" 
                                            onclick="editTag({{ $tag->id }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Pagination -->
            <div class="mt-4 d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing {{ $tags->firstItem() ?? 0 }} to {{ $tags->lastItem() ?? 0 }} of {{ $tags->total() }} tags
                </div>
                <div>
                    {{ $tags->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-tags fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">No tags found</h5>
                <p class="text-muted">
                    @if(request()->hasAny(['search', 'status', 'color', 'usage', 'active']))
                        Try adjusting your filters or 
                        <a href="{{ route('receptionist.tags.list') }}">clear all filters</a>
                    @else
                        Start by registering some tags
                    @endif
                </p>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registerTagModal">
                    <i class="fas fa-plus-circle me-2"></i> Register First Tag
                </button>
            </div>
        @endif
    </div>
</div>

<!-- Register Tag Modal -->
<div class="modal fade" id="registerTagModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i> Register New Tag
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="registerTagForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Tag Number *</label>
                        <input type="text" class="form-control" name="tag_number" required
                               placeholder="e.g., 001, TAG-001">
                        <small class="text-muted">Enter the exact tag number as printed on the physical tag</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <select class="form-select" name="color">
                            <option value="">Select Color</option>
                            <option value="red">Red</option>
                            <option value="blue">Blue</option>
                            <option value="green">Green</option>
                            <option value="yellow">Yellow</option>
                            <option value="purple">Purple</option>
                            <option value="orange">Orange</option>
                            <option value="pink">Pink</option>
                            <option value="black">Black</option>
                            <option value="white">White</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" rows="3"
                                  placeholder="Optional notes about this tag..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="registerTag()">
                    <i class="fas fa-plus-circle me-2"></i> Register Tag
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Tag Modal -->
<div class="modal fade" id="editTagModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i> Edit Tag
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editTagForm">
                    @csrf
                    <input type="hidden" id="editTagId" name="tag_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Tag Number *</label>
                        <input type="text" class="form-control" id="editTagNumber" name="tag_number" readonly>
                        <small class="text-muted">Tag number cannot be changed</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <select class="form-select" id="editTagColor" name="color">
                            <option value="">Select Color</option>
                            <option value="red">Red</option>
                            <option value="blue">Blue</option>
                            <option value="green">Green</option>
                            <option value="yellow">Yellow</option>
                            <option value="purple">Purple</option>
                            <option value="orange">Orange</option>
                            <option value="pink">Pink</option>
                            <option value="black">Black</option>
                            <option value="white">White</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" id="editTagNotes" name="notes" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Active Status</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="editTagActive" name="is_active">
                            <label class="form-check-label" for="editTagActive">
                                Tag is active and can be used
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="updateTag()">
                    <i class="fas fa-save me-2"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Return Tag Modal -->
<div class="modal fade" id="returnTagModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-undo me-2"></i> Return Tag
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="returnTagForm">
                    @csrf
                    <input type="hidden" id="returnTagId" name="tag_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Tag Condition *</label>
                        <select class="form-select" name="condition" required>
                            <option value="good">Good - Ready for reuse</option>
                            <option value="damaged">Damaged - Needs repair/replacement</option>
                            <option value="lost">Lost - Cannot be found</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" rows="3"
                                  placeholder="Optional notes about the return..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" onclick="processReturnTag()">
                    <i class="fas fa-undo me-2"></i> Return Tag
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Change Status Modal -->
<div class="modal fade" id="changeStatusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exchange-alt me-2"></i> Change Tag Status
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="changeStatusForm">
                    @csrf
                    <input type="hidden" id="statusTagId" name="tag_id">
                    <input type="hidden" id="statusNewStatus" name="status">
                    
                    <div class="alert alert-info">
                        <p class="mb-2">You are about to change the status to: <strong id="statusDisplay"></strong></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Reason *</label>
                        <textarea class="form-control" name="reason" rows="3" required
                                  placeholder="Please provide a reason for this status change..."></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Additional Notes</label>
                        <textarea class="form-control" name="notes" rows="2"
                                  placeholder="Optional additional notes..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="processStatusChange()">
                    <i class="fas fa-check me-2"></i> Confirm Change
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .color-dot {
        display: inline-block;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 2px solid #ddd;
        vertical-align: middle;
    }
    
    .tag-card {
        transition: all 0.3s ease;
        border: 1px solid #e0e0e0;
    }
    
    .tag-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .table tbody tr {
        transition: background-color 0.2s ease;
    }
    
    .table tbody tr:hover {
        background-color: rgba(52, 152, 219, 0.05);
    }
    
    .btn-group-sm > .btn {
        padding: 0.25rem 0.5rem;
    }
    
    /* Custom Pagination Styles */
    .pagination {
        margin-bottom: 0;
    }
    
    .pagination .page-link {
        color: var(--primary-color);
        border: 1px solid #dee2e6;
        padding: 0.5rem 0.75rem;
        margin: 0 2px;
        border-radius: 6px;
        transition: all 0.3s ease;
    }
    
    .pagination .page-link:hover {
        background-color: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        transform: translateY(-2px);
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .pagination .page-item.active .page-link {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
        font-weight: 600;
        box-shadow: 0 2px 5px rgba(52, 152, 219, 0.3);
    }
    
    .pagination .page-item.disabled .page-link {
        color: #6c757d;
        pointer-events: none;
        background-color: #fff;
        border-color: #dee2e6;
        opacity: 0.5;
    }
    
    .pagination .page-link:focus {
        box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        z-index: 3;
    }
    
    /* Responsive pagination */
    @media (max-width: 576px) {
        .pagination {
            font-size: 0.875rem;
        }
        
        .pagination .page-link {
            padding: 0.375rem 0.5rem;
            margin: 0 1px;
        }
        
        .pagination-info {
            font-size: 0.875rem;
            margin-bottom: 10px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    let currentTagId = null;
    let currentView = 'table';
    
    // Initialize tooltips
    $(document).ready(function() {
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
    
    // Toggle between table and grid view
    function toggleView() {
        if (currentView === 'table') {
            $('#tableView').hide();
            $('#gridView').show();
            $('#viewIcon').removeClass('fa-th').addClass('fa-list');
            $('#viewText').text('Table View');
            currentView = 'grid';
        } else {
            $('#gridView').hide();
            $('#tableView').show();
            $('#viewIcon').removeClass('fa-list').addClass('fa-th');
            $('#viewText').text('Grid View');
            currentView = 'table';
        }
    }
    
    // Register new tag
    function registerTag() {
        const formData = $('#registerTagForm').serialize();
        
        $.ajax({
            url: '{{ route("receptionist.tags.register") }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    $('#registerTagModal').modal('hide');
                    location.reload();
                }
            },
            error: function(xhr) {
                alert('Failed to register tag: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }
    
    // Edit tag - load tag data
    function editTag(tagId) {
        $.ajax({
            url: `/receptionist/tags/${tagId}`,
            method: 'GET',
            success: function(response) {
                // Assuming the show route returns JSON when requested via AJAX
                // You may need to create a separate API endpoint
                $('#editTagId').val(tagId);
                $('#editTagNumber').val(response.tag_number);
                $('#editTagColor').val(response.color);
                $('#editTagNotes').val(response.notes);
                $('#editTagActive').prop('checked', response.is_active);
                $('#editTagModal').modal('show');
            },
            error: function() {
                alert('Failed to load tag details');
            }
        });
    }
    
    // Update tag
    function updateTag() {
        const tagId = $('#editTagId').val();
        const formData = $('#editTagForm').serialize();
        
        $.ajax({
            url: `/receptionist/tags/${tagId}/update`,
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    alert('Tag updated successfully');
                    $('#editTagModal').modal('hide');
                    location.reload();
                }
            },
            error: function(xhr) {
                alert('Failed to update tag: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }
    
    // Return tag modal
    function returnTagModal(tagId) {
        currentTagId = tagId;
        $('#returnTagId').val(tagId);
        $('#returnTagModal').modal('show');
    }
    
    // Process tag return
    function processReturnTag() {
        const tagId = $('#returnTagId').val();
        const formData = $('#returnTagForm').serialize();
        
        $.ajax({
            url: `{{ route("receptionist.tags.return", ":tag") }}`.replace(':tag', tagId),
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    alert('Tag returned successfully');
                    $('#returnTagModal').modal('hide');
                    location.reload();
                }
            },
            error: function(xhr) {
                alert('Failed to return tag: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }
    
    // Change status
    function changeStatus(tagId, status) {
        $('#statusTagId').val(tagId);
        $('#statusNewStatus').val(status);
        $('#statusDisplay').text(status.toUpperCase());
        $('#changeStatusModal').modal('show');
    }
    
    // Process status change
    function processStatusChange() {
        const formData = $('#changeStatusForm').serialize();
        const tagId = $('#statusTagId').val();
        
        $.ajax({
            url: `{{ route("receptionist.tags.update-status", ":tag") }}`.replace(':tag', tagId),
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    alert('Status updated successfully');
                    $('#changeStatusModal').modal('hide');
                    location.reload();
                }
            },
            error: function(xhr) {
                alert('Failed to update status: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }
    
    // Auto-submit filter form when select changes
    $('select[name="status"], select[name="color"], select[name="usage"], select[name="active"]').on('change', function() {
        $('#filterForm').submit();
    });
</script>
@endpush