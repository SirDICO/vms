@extends('layouts.app')

@section('title', 'Manage Tags - VMS')

@section('page-title', 'Tag Management')
@section('page-description', 'Physical visitor tag tracking and management')

@section('header-actions')
    <div class="d-flex">
        <a href="{{ route('receptionist.dashboard') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
        </a>
        <button type="button" class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#registerTagModal">
            <i class="fas fa-plus-circle me-2"></i> Register Tag
        </button>
        <button type="button" class="btn btn-info me-2" data-bs-toggle="modal" data-bs-target="#registerBulkTagsModal">
            <i class="fas fa-layer-group me-2"></i> Register Multiple Tags
        </button>
        <a href="{{ route('receptionist.tags.list') }}" class="btn btn-primary">
            <i class="fas fa-list me-2"></i> View All Tags
        </a>
    </div>
@endsection

@section('content')
<div class="row">
    <!-- Statistics Cards -->
    <div class="col-md-2 col-6 mb-4">
        <div class="card stat-card bg-success text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-tag"></i>
                </div>
                <h2 class="stat-number">{{ $totalTags }}</h2>
                <p class="stat-label">Total Tags</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-2 col-6 mb-4">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="stat-number">{{ $availableTags }}</h2>
                <p class="stat-label">Available</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-2 col-6 mb-4">
        <div class="card stat-card bg-info text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <h2 class="stat-number">{{ $issuedTags }}</h2>
                <p class="stat-label">Issued</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-2 col-6 mb-4">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h2 class="stat-number">{{ $damagedTags }}</h2>
                <p class="stat-label">Damaged</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-2 col-6 mb-4">
        <div class="card stat-card bg-danger text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h2 class="stat-number">{{ $lostTags }}</h2>
                <p class="stat-label">Lost</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-2 col-6 mb-4">
        <div class="card stat-card bg-secondary text-white">
            <div class="card-body text-center">
                <div class="stat-icon">
                    <i class="fas fa-trash-alt"></i>
                </div>
                <h2 class="stat-number">{{ $retiredTags }}</h2>
                <p class="stat-label">Retired</p>
            </div>
        </div>
    </div>
</div>

<!-- Tag Search Widget -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-search me-2"></i> Quick Tag Search
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-tag"></i></span>
                            <input type="text" class="form-control" id="quickTagSearch" 
                                   placeholder="Enter tag number to search...">
                            <button class="btn btn-primary" type="button" onclick="quickSearchTag()">
                                <i class="fas fa-search me-1"></i> Search
                            </button>
                        </div>
                    </div>
                </div>
                <div id="searchResult" class="mt-3" style="display: none;">
                    <div class="alert alert-info">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Tag: <strong id="resultTagNumber"></strong></h6>
                                <p class="mb-1">Status: <span id="resultStatus"></span></p>
                                <p class="mb-1">Color: <span id="resultColor"></span></p>
                                <p class="mb-0">Usage Count: <span id="resultUsage"></span> | Last Used: <span id="resultLastUsed"></span></p>
                            </div>
                            <div>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewTagDetails()">
                                    <i class="fas fa-eye"></i> View Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daily Activity -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-day me-2"></i> Today's Activity
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h3 class="text-success">{{ $todayIssued }}</h3>
                        <p class="text-muted mb-0">Tags Issued</p>
                    </div>
                    <div class="col-6">
                        <h3 class="text-info">{{ $todayReturned }}</h3>
                        <p class="text-muted mb-0">Tags Returned</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-palette me-2"></i> Color Distribution
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($colorDistribution as $color)
                    <div class="col-4 mb-2">
                        <div class="d-flex align-items-center">
                            <div class="color-circle me-2" style="background-color: {{ $color->color }};"></div>
                            <div>
                                <strong>{{ $color->count }}</strong>
                                <div class="small text-muted">{{ ucfirst($color->color) }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recently Issued Tags -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i> Recently Issued Tags
                </h5>
                <a href="{{ route('receptionist.tags.list', ['status' => 'issued']) }}" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body">
                @if($recentlyIssued->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tag</th>
                                <th>Visitor</th>
                                <th>Issued At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentlyIssued as $tag)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">{{ $tag->tag_number }}</span>
                                    @if($tag->color)
                                    <div class="small text-muted">{{ ucfirst($tag->color) }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($tag->currentVisitor)
                                        <strong>{{ $tag->currentVisitor->full_name }}</strong>
                                        <div class="small text-muted">{{ $tag->currentVisitor->visitor_code }}</div>
                                    @else
                                        <span class="text-muted">No visitor</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $tag->last_issued_at ? $tag->last_issued_at->format('h:i A') : 'N/A' }}
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-warning"
                                            onclick="returnTag({{ $tag->id }})">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-3">
                    <i class="fas fa-tags fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">No tags issued recently</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Most Used Tags -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i> Most Used Tags
                </h5>
            </div>
            <div class="card-body">
                @if($mostUsedTags->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tag</th>
                                <th>Color</th>
                                <th>Usage Count</th>
                                <th>Last Used</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mostUsedTags as $tag)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">{{ $tag->tag_number }}</span>
                                </td>
                                <td>{{ $tag->color ? ucfirst($tag->color) : 'N/A' }}</td>
                                <td>
                                    <strong>{{ $tag->usage_count }}</strong>
                                </td>
                                <td>
                                    {{ $tag->days_since_last_use }}
                                </td>
                                <td>
                                    <span class="badge bg-{{ $tag->status === 'available' ? 'success' : ($tag->status === 'issued' ? 'primary' : 'warning') }}">
                                        {{ ucfirst($tag->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-3">
                    <i class="fas fa-chart-bar fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">No usage data available</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Inactive Tags -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-clock me-2"></i> Inactive Tags (Not used in 30+ days)
                </h5>
                <a href="{{ route('receptionist.tags.list', ['usage' => 'rare']) }}" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body">
                @if($inactiveTags->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tag</th>
                                <th>Color</th>
                                <th>Last Used</th>
                                <th>Usage Count</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inactiveTags as $tag)
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark">{{ $tag->tag_number }}</span>
                                </td>
                                <td>{{ $tag->color ? ucfirst($tag->color) : 'N/A' }}</td>
                                <td>
                                    {{ $tag->last_issued_at ? $tag->last_issued_at->format('M d, Y') : 'Never' }}
                                </td>
                                <td>{{ $tag->usage_count }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-success"
                                            onclick="markTagAsAvailable({{ $tag->id }})"
                                            title="Mark as Available">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-3">
                    <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                    <p class="text-muted mb-0">All tags are active and in use!</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Register Single Tag Modal -->
<div class="modal fade" id="registerTagModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i>
                    Register New Tag
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="registerTagForm">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Tag Number *</label>
                        <input type="text" class="form-control" name="tag_number" 
                               placeholder="e.g., 001, TAG-001, or any unique identifier" required>
                        <small class="text-muted">Enter the physical tag number exactly as printed</small>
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

<!-- Register Multiple Tags Modal -->
<div class="modal fade" id="registerBulkTagsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-layer-group me-2"></i>
                    Register Multiple Tags
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="registerBulkTagsForm">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Tag Numbers *</label>
                        <textarea class="form-control" name="tag_numbers" rows="10" 
                                  placeholder="Enter tag numbers (one per line or comma-separated)
Example:
001
002
003
or
001, 002, 003" required></textarea>
                        <small class="text-muted">Enter each tag number on a new line or separated by commas</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Color (applies to all)</label>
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
                        <label class="form-label">Notes (applies to all)</label>
                        <textarea class="form-control" name="notes" rows="3" 
                                  placeholder="Optional notes about these tags..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="registerBulkTags()">
                    <i class="fas fa-layer-group me-2"></i> Register Tags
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
                    <i class="fas fa-undo me-2"></i>
                    Return Tag
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="returnTagForm">
                    @csrf
                    <input type="hidden" name="tag_id" id="returnTagId">
                    
                    <div class="mb-3">
                        <label class="form-label">Condition *</label>
                        <select class="form-select" name="condition" required>
                            <option value="good">Good - Ready for reuse</option>
                            <option value="damaged">Damaged - Needs repair/replacement</option>
                            <option value="lost">Lost - Cannot be found</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" rows="3" 
                                  placeholder="Optional notes about the condition..."></textarea>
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
@endsection

@push('styles')
<style>
    .color-circle {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid #ddd;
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
</style>
@endpush

@push('scripts')
<script>
    let currentTagId = null;
    let currentSearchedTag = null;
    
    // Quick tag search
    function quickSearchTag() {
        const tagNumber = $('#quickTagSearch').val().trim();
        
        if (!tagNumber) {
            alert('Please enter a tag number');
            return;
        }
        
        $.ajax({
            url: '{{ route("receptionist.tags.search") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                tag_number: tagNumber
            },
            success: function(data) {
                currentSearchedTag = data.tag;
                $('#resultTagNumber').text(data.tag.tag_number);
                $('#resultStatus').html('<span class="badge bg-' + 
                    (data.tag.status === 'available' ? 'success' : 
                     data.tag.status === 'issued' ? 'primary' : 'warning') + '">' + 
                    data.tag.status.toUpperCase() + '</span>');
                $('#resultColor').text(data.tag.color || 'N/A');
                $('#resultUsage').text(data.tag.usage_count);
                $('#resultLastUsed').text(data.tag.last_used);
                $('#searchResult').slideDown();
            },
            error: function(xhr) {
                $('#searchResult').slideUp();
                alert(xhr.responseJSON?.message || 'Tag not found');
            }
        });
    }
    
    // Allow search on Enter key
    $('#quickTagSearch').on('keypress', function(e) {
        if (e.which === 13) {
            quickSearchTag();
        }
    });
    
    // View tag details
    function viewTagDetails() {
        if (currentSearchedTag) {
            window.location.href = '{{ route("receptionist.tags.show", ":id") }}'.replace(':id', currentSearchedTag.id);
        }
    }
    
    // Register single tag
    function registerTag() {
        const formData = $('#registerTagForm').serialize();
        
        $.ajax({
            url: '{{ route("receptionist.tags.register") }}',
            method: 'POST',
            data: formData,
            success: function(data) {
                alert(data.message);
                $('#registerTagModal').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                alert('Failed to register tag: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }
    
    // Register bulk tags
    function registerBulkTags() {
        const formData = $('#registerBulkTagsForm').serialize();
        
        $.ajax({
            url: '{{ route("receptionist.tags.register-bulk") }}',
            method: 'POST',
            data: formData,
            success: function(data) {
                alert(data.message);
                $('#registerBulkTagsModal').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                alert('Failed to register tags: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }
    
    function returnTag(tagId) {
        currentTagId = tagId;
        $('#returnTagId').val(tagId);
        $('#returnTagModal').modal('show');
    }
    
    function processReturnTag() {
        const formData = $('#returnTagForm').serialize();
        
        $.ajax({
            url: '{{ route("receptionist.tags.return", ":tag") }}'.replace(':tag', currentTagId),
            method: 'POST',
            data: formData,
            success: function(data) {
                alert('Tag returned successfully!');
                $('#returnTagModal').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                alert('Failed to return tag: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }
    
    function markTagAsAvailable(tagId) {
        if (!confirm('Mark this tag as available?')) return;
        
        $.ajax({
            url: '{{ route("receptionist.tags.update-status", ":tag") }}'.replace(':tag', tagId),
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                status: 'available',
                reason: 'Marked as available'
            },
            success: function(data) {
                alert('Tag marked as available!');
                location.reload();
            },
            error: function(xhr) {
                alert('Failed to update tag: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    }
</script>
@endpush