@extends('layouts.app')

@section('title', 'Tag Details - ' . $tag->tag_number)

@section('page-title', 'Tag: ' . $tag->tag_number)
@section('page-description', 'Detailed information and history')

@section('header-actions')
    <div class="d-flex">
        <a href="{{ route('receptionist.tags.list') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-2"></i> Back to List
        </a>
        
        @if($tag->status === 'issued')
            <button type="button" class="btn btn-warning me-2" onclick="returnTagModal()">
                <i class="fas fa-undo me-2"></i> Return Tag
            </button>
        @endif
        
        <button type="button" class="btn btn-info me-2" onclick="editTag()">
            <i class="fas fa-edit me-2"></i> Edit Tag
        </button>
        
        <div class="btn-group">
            <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-cog me-2"></i> Actions
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                @if($tag->status !== 'available' && $tag->status !== 'issued')
                    <li>
                        <a class="dropdown-item" href="#" onclick="changeStatus('available')">
                            <i class="fas fa-check text-success"></i> Mark Available
                        </a>
                    </li>
                @endif
                @if($tag->status !== 'damaged')
                    <li>
                        <a class="dropdown-item" href="#" onclick="changeStatus('damaged')">
                            <i class="fas fa-exclamation-triangle text-warning"></i> Mark Damaged
                        </a>
                    </li>
                @endif
                @if($tag->status !== 'lost')
                    <li>
                        <a class="dropdown-item" href="#" onclick="changeStatus('lost')">
                            <i class="fas fa-search text-danger"></i> Mark Lost
                        </a>
                    </li>
                @endif
                @if($tag->status !== 'retired')
                    <li>
                        <a class="dropdown-item" href="#" onclick="changeStatus('retired')">
                            <i class="fas fa-trash text-secondary"></i> Mark Retired
                        </a>
                    </li>
                @endif
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="#" onclick="printTagDetails()">
                        <i class="fas fa-print"></i> Print Details
                    </a>
                </li>
            </ul>
        </div>
    </div>
@endsection

@section('content')
<div class="row">
    <!-- Tag Overview Card -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-tag me-2"></i> Tag Overview
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="tag-number-display">
                        {{ $tag->tag_number }}
                    </div>
                    <span class="badge bg-{{ 
                        $tag->status === 'available' ? 'success' : 
                        ($tag->status === 'issued' ? 'primary' : 
                        ($tag->status === 'lost' ? 'danger' : 
                        ($tag->status === 'damaged' ? 'warning' : 'secondary'))) 
                    }} fs-6">
                        {{ ucfirst($tag->status) }}
                    </span>
                </div>
                
                <div class="info-group">
                    <div class="info-item">
                        <i class="fas fa-palette text-muted"></i>
                        <span class="label">Color:</span>
                        <span class="value">
                            @if($tag->color)
                                <span class="color-dot" style="background-color: {{ $tag->color }};"></span>
                                {{ ucfirst($tag->color) }}
                            @else
                                <span class="text-muted">Not specified</span>
                            @endif
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-toggle-on text-muted"></i>
                        <span class="label">Active Status:</span>
                        <span class="value">
                            @if($tag->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-chart-line text-muted"></i>
                        <span class="label">Usage Count:</span>
                        <span class="value"><strong>{{ $tag->usage_count }}</strong> times</span>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-clock text-muted"></i>
                        <span class="label">Last Issued:</span>
                        <span class="value">
                            @if($tag->last_issued_at)
                                {{ $tag->last_issued_at->format('M d, Y h:i A') }}
                                <br>
                                <small class="text-muted">{{ $tag->last_issued_at->diffForHumans() }}</small>
                            @else
                                <span class="text-muted">Never issued</span>
                            @endif
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-undo text-muted"></i>
                        <span class="label">Last Returned:</span>
                        <span class="value">
                            @if($tag->last_returned_at)
                                {{ $tag->last_returned_at->format('M d, Y h:i A') }}
                                <br>
                                <small class="text-muted">{{ $tag->last_returned_at->diffForHumans() }}</small>
                            @else
                                <span class="text-muted">Never returned</span>
                            @endif
                        </span>
                    </div>
                    
                    @if($tag->notes)
                    <div class="info-item">
                        <i class="fas fa-sticky-note text-muted"></i>
                        <span class="label">Notes:</span>
                        <span class="value">{{ $tag->notes }}</span>
                    </div>
                    @endif
                </div>
                
                <hr>
                
                <div class="info-group">
                    <div class="info-item">
                        <i class="fas fa-user text-muted"></i>
                        <span class="label">Created By:</span>
                        <span class="value">{{ $tag->creator->name ?? 'System' }}</span>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-calendar text-muted"></i>
                        <span class="label">Created At:</span>
                        <span class="value">{{ $tag->created_at->format('M d, Y h:i A') }}</span>
                    </div>
                    
                    @if($tag->updated_at != $tag->created_at)
                    <div class="info-item">
                        <i class="fas fa-user-edit text-muted"></i>
                        <span class="label">Last Updated:</span>
                        <span class="value">
                            {{ $tag->updated_at->format('M d, Y h:i A') }}
                            @if($tag->updater)
                                <br><small class="text-muted">by {{ $tag->updater->name }}</small>
                            @endif
                        </span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Current & Last Visitor Info -->
    <div class="col-md-8 mb-4">
        <!-- Current Visitor -->
        @if($tag->currentVisitor)
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-user-check me-2"></i> Current Visitor
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-2">
                            <strong>Name:</strong> {{ $tag->currentVisitor->full_name }}
                        </p>
                        <p class="mb-2">
                            <strong>Visitor Code:</strong> 
                            <span class="badge bg-info">{{ $tag->currentVisitor->visitor_code }}</span>
                        </p>
                        <p class="mb-2">
                            <strong>Email:</strong> {{ $tag->currentVisitor->email ?? 'N/A' }}
                        </p>
                        <p class="mb-2">
                            <strong>Phone:</strong> {{ $tag->currentVisitor->phone_number ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2">
                            <strong>Purpose:</strong> {{ $tag->currentVisitor->purpose_of_visit ?? 'N/A' }}
                        </p>
                        <p class="mb-2">
                            <strong>Host:</strong> {{ $tag->currentVisitor->host->name ?? 'N/A' }}
                        </p>
                        <p class="mb-2">
                            <strong>Check-in Time:</strong> 
                            {{ $tag->currentVisitor->check_in_time ? \Carbon\Carbon::parse($tag->currentVisitor->check_in_time)->format('M d, Y h:i A') : 'N/A' }}
                        </p>
                        <p class="mb-0">
                            <strong>Status:</strong> 
                            <span class="badge bg-{{ $tag->currentVisitor->status === 'checked_in' ? 'success' : 'warning' }}">
                                {{ ucfirst(str_replace('_', ' ', $tag->currentVisitor->status)) }}
                            </span>
                        </p>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('receptionist.visitors.show', $tag->currentVisitor->id) }}" 
                       class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye me-1"></i> View Visitor Details
                    </a>
                    <button type="button" class="btn btn-sm btn-warning" onclick="returnTagModal()">
                        <i class="fas fa-undo me-1"></i> Return Tag
                    </button>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Last Visitor -->
        @if($tag->lastVisitor && (!$tag->currentVisitor || $tag->lastVisitor->id != $tag->currentVisitor->id))
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user-clock me-2"></i> Last Visitor
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-2">
                            <strong>Name:</strong> {{ $tag->lastVisitor->full_name }}
                        </p>
                        <p class="mb-2">
                            <strong>Visitor Code:</strong> 
                            <span class="badge bg-secondary">{{ $tag->lastVisitor->visitor_code }}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2">
                            <strong>Last Visit:</strong> 
                            {{ $tag->lastVisitor->check_in_time ? \Carbon\Carbon::parse($tag->lastVisitor->check_in_time)->format('M d, Y h:i A') : 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Usage Statistics -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i> Usage Statistics
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="stat-box">
                            <div class="stat-value">{{ $tag->usage_count }}</div>
                            <div class="stat-label">Total Uses</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-box">
                            <div class="stat-value">
                                @if($tag->last_issued_at)
                                    {{ $tag->last_issued_at->diffInDays(now()) }}
                                @else
                                    -
                                @endif
                            </div>
                            <div class="stat-label">Days Since Last Use</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-box">
                            <div class="stat-value">
                                @if($tag->created_at)
                                    {{ $tag->created_at->diffInDays(now()) }}
                                @else
                                    -
                                @endif
                            </div>
                            <div class="stat-label">Days in System</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Usage History -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i> Recent Usage History
                </h5>
            </div>
            <div class="card-body">
                @if($usageHistory && $usageHistory->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Visitor</th>
                                    <th>Visitor Code</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Duration</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($usageHistory as $visitor)
                                <tr>
                                    <td>
                                        <a href="{{ route('receptionist.visitors.show', $visitor->id) }}">
                                            {{ $visitor->full_name }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $visitor->visitor_code }}</span>
                                    </td>
                                    <td>
                                        {{ $visitor->check_in_time ? \Carbon\Carbon::parse($visitor->check_in_time)->format('M d, h:i A') : 'N/A' }}
                                    </td>
                                    <td>
                                        {{ $visitor->check_out_time ? \Carbon\Carbon::parse($visitor->check_out_time)->format('M d, h:i A') : '-' }}
                                    </td>
                                    <td>
                                        @if($visitor->check_in_time && $visitor->check_out_time)
                                            {{ \Carbon\Carbon::parse($visitor->check_in_time)->diffForHumans(\Carbon\Carbon::parse($visitor->check_out_time), true) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No usage history available</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Activity Log -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-clipboard-list me-2"></i> Activity Log
                </h5>
            </div>
            <div class="card-body">
                @if($tag->logs && $tag->logs->count() > 0)
                    <div class="timeline">
                        @foreach($tag->logs as $log)
                        <div class="timeline-item">
                            <div class="timeline-marker">
                                <i class="{{ $log->action_icon }}"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</h6>
                                        <p class="mb-1 text-muted">{{ $log->formatted_details }}</p>
                                        <small class="text-muted">
                                            <i class="fas fa-user"></i> {{ $log->user->name ?? 'System' }} • 
                                            <i class="fas fa-clock"></i> {{ $log->created_at->format('M d, Y h:i A') }}
                                            ({{ $log->created_at->diffForHumans() }})
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No activity logs available</p>
                    </div>
                @endif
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
                    <div class="mb-3">
                        <label class="form-label">Tag Number *</label>
                        <input type="text" class="form-control" name="tag_number" 
                               value="{{ $tag->tag_number }}" readonly>
                        <small class="text-muted">Tag number cannot be changed</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <select class="form-select" name="color">
                            <option value="">Select Color</option>
                            <option value="red" {{ $tag->color == 'red' ? 'selected' : '' }}>Red</option>
                            <option value="blue" {{ $tag->color == 'blue' ? 'selected' : '' }}>Blue</option>
                            <option value="green" {{ $tag->color == 'green' ? 'selected' : '' }}>Green</option>
                            <option value="yellow" {{ $tag->color == 'yellow' ? 'selected' : '' }}>Yellow</option>
                            <option value="purple" {{ $tag->color == 'purple' ? 'selected' : '' }}>Purple</option>
                            <option value="orange" {{ $tag->color == 'orange' ? 'selected' : '' }}>Orange</option>
                            <option value="pink" {{ $tag->color == 'pink' ? 'selected' : '' }}>Pink</option>
                            <option value="black" {{ $tag->color == 'black' ? 'selected' : '' }}>Black</option>
                            <option value="white" {{ $tag->color == 'white' ? 'selected' : '' }}>White</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" rows="3">{{ $tag->notes }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" 
                                   id="isActive" {{ $tag->is_active ? 'checked' : '' }}>
                            <label class="form-check-label" for="isActive">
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
                    <input type="hidden" id="newStatus" name="status">
                    
                    <div class="alert alert-info">
                        <p class="mb-0">Changing status to: <strong id="statusDisplay"></strong></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Reason *</label>
                        <textarea class="form-control" name="reason" rows="3" required
                                  placeholder="Please provide a reason..."></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Additional Notes</label>
                        <textarea class="form-control" name="notes" rows="2"></textarea>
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
    .tag-number-display {
        font-size: 3rem;
        font-weight: 700;
        color: var(--primary-color);
        padding: 20px;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border-radius: 10px;
        margin-bottom: 15px;
        letter-spacing: 2px;
    }
    
    .info-group {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .info-item {
        display: grid;
        grid-template-columns: 25px 120px 1fr;
        gap: 10px;
        align-items: start;
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .info-item:last-child {
        border-bottom: none;
    }
    
    .info-item .label {
        font-weight: 500;
        color: #666;
    }
    
    .info-item .value {
        color: #333;
    }
    
    .color-dot {
        display: inline-block;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 2px solid #ddd;
        vertical-align: middle;
    }
    
    .stat-box {
        padding: 20px;
        background: #f8f9fa;
        border-radius: 8px;
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-color);
    }
    
    .stat-label {
        font-size: 0.85rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    /* Timeline Styles */
    .timeline {
        position: relative;
        padding: 20px 0;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e0e0e0;
    }
    
    .timeline-item {
        position: relative;
        padding-left: 50px;
        margin-bottom: 30px;
    }
    
    .timeline-item:last-child {
        margin-bottom: 0;
    }
    
    .timeline-marker {
        position: absolute;
        left: 0;
        top: 0;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: white;
        border: 3px solid var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1;
    }
    
    .timeline-marker i {
        font-size: 0.875rem;
    }
    
    .timeline-content {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        border-left: 3px solid var(--primary-color);
    }
    
    .timeline-content h6 {
        color: var(--primary-color);
        font-weight: 600;
    }
    
    @media print {
        .no-print {
            display: none !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    function editTag() {
        $('#editTagModal').modal('show');
    }

    function updateTag() {
        const formData = $('#editTagForm').serialize();
        
        $.ajax({
            url: '{{ route("receptionist.tags.update", $tag->id) }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    alert('Tag updated successfully');
                    location.reload();
                }
            },
            error: function(xhr) {
                alert('Failed to update tag: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }

    function returnTagModal() {
        $('#returnTagModal').modal('show');
    }

    function processReturnTag() {
        const formData = $('#returnTagForm').serialize();
        
        $.ajax({
            url: '{{ route("receptionist.tags.return", $tag->id) }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    alert('Tag returned successfully');
                    location.reload();
                }
            },
            error: function(xhr) {
                alert('Failed to return tag: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }

    function changeStatus(status) {
        $('#newStatus').val(status);
        $('#statusDisplay').text(status.toUpperCase());
        $('#changeStatusModal').modal('show');
    }

    function processStatusChange() {
        const formData = $('#changeStatusForm').serialize();
        const tagId = '{{ $tag->id }}';
        
        $.ajax({
            url: '{{ route("receptionist.tags.update-status", $tag->id) }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    alert('Tag status updated successfully');
                    location.reload();
                }
            },
            error: function(xhr) {
                alert('Failed to update status: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }

    function printTagDetails() {
        window.print();
    }
</script>
@endpush