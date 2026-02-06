@extends('layouts.app')

@section('title', 'Activity Logs - Admin Dashboard')

@section('page-title', 'Activity Logs')
@section('page-description', 'System activity and audit trail')

@section('header-actions')
    <a href="{{ route('admin.logs.export') }}" class="btn btn-success">
        <i class="fas fa-file-export me-2"></i> Export CSV
    </a>
    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#clearOldModal">
        <i class="fas fa-broom me-2"></i> Clear Old
    </button>
    <a href="{{ route('admin.logs.clear-all') }}" class="btn btn-danger">
        <i class="fas fa-trash-alt me-2"></i> Clear All
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-2 col-6 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center p-3">
                        <h6 class="mb-1">Today</h6>
                        <h3>{{ $stats['today'] }}</h3>
                        <small>Activities</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center p-3">
                        <h6 class="mb-1">Yesterday</h6>
                        <h3>{{ $stats['yesterday'] }}</h3>
                        <small>Activities</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center p-3">
                        <h6 class="mb-1">This Week</h6>
                        <h3>{{ $stats['this_week'] }}</h3>
                        <small>Activities</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center p-3">
                        <h6 class="mb-1">This Month</h6>
                        <h3>{{ $stats['this_month'] }}</h3>
                        <small>Activities</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body p-3">
                        <h6 class="mb-2">Total Activities</h6>
                        <h2 class="text-center">{{ $stats['total'] }}</h2>
                        <div class="progress" style="height: 5px;">
                            <div class="progress-bar bg-success" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Filters Card -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.logs.index') }}" id="filterForm">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Description, User, Properties...">
                        </div>
                        
                        <div class="col-md-2 mb-3">
                            <label for="causer_id" class="form-label">User</label>
                            <select class="form-select" id="causer_id" name="causer_id">
                                <option value="">All Users</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ request('causer_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-2 mb-3">
                            <label for="log_name" class="form-label">Log Name</label>
                            <select class="form-select" id="log_name" name="log_name">
                                <option value="">All Logs</option>
                                @foreach($logNames as $name)
                                    <option value="{{ $name }}" {{ request('log_name') == $name ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-2 mb-3">
                            <label for="date_from" class="form-label">Date From</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" 
                                   value="{{ request('date_from') }}">
                        </div>
                        
                        <div class="col-md-2 mb-3">
                            <label for="date_to" class="form-label">Date To</label>
                            <input type="date" class="form-control" id="date_to" name="date_to" 
                                   value="{{ request('date_to') }}">
                        </div>
                        
                        <div class="col-md-1 mb-3 d-flex align-items-end">
                            <div class="d-flex gap-2 w-100">
                                <button type="submit" class="btn btn-primary flex-fill">
                                    <i class="fas fa-filter"></i>
                                </button>
                                <a href="{{ route('admin.logs.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="description" class="form-label">Action</label>
                            <select class="form-select" id="description" name="description">
                                <option value="">All Actions</option>
                                @foreach($descriptions as $desc)
                                    <option value="{{ $desc }}" {{ request('description') == $desc ? 'selected' : '' }}>
                                        {{ ucfirst($desc) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="subject_type" class="form-label">Subject Type</label>
                            <select class="form-select" id="subject_type" name="subject_type">
                                <option value="">All Types</option>
                                @foreach($subjectTypes as $type)
                                    @php
                                        $typeName = class_basename($type);
                                    @endphp
                                    <option value="{{ $type }}" {{ request('subject_type') == $type ? 'selected' : '' }}>
                                        {{ $typeName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="event" class="form-label">Event</label>
                            <select class="form-select" id="event" name="event">
                                <option value="">All Events</option>
                                @foreach($events as $event)
                                    <option value="{{ $event }}" {{ request('event') == $event ? 'selected' : '' }}>
                                        {{ $event }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="has_properties" name="has_properties" 
                                       value="1" {{ request('has_properties') ? 'checked' : '' }}>
                                <label class="form-check-label" for="has_properties">
                                    Has Properties Only
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Activity Logs Table -->
        <div class="card">
            <div class="card-body">
                @if($activities->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Time</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Subject</th>
                                <th>Properties</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activities as $activity)
                            <tr>
                                <td>
                                    <small class="text-muted">#{{ $activity->id }}</small>
                                </td>
                                <td>
                                    <div>{{ $activity->created_at->format('M d, Y') }}</div>
                                    <small class="text-muted">{{ $activity->created_at->format('h:i A') }}</small>
                                </td>
                                <td>
                                    @if($activity->causer)
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar-sm me-2">
                                                {{ substr($activity->causer->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <strong>{{ $activity->causer->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $activity->causer->email }}</small>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted">System</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($activity->description) }}</span>
                                    @if($activity->log_name)
                                        <br>
                                        <small class="text-muted">{{ $activity->log_name }}</small>
                                    @endif
                                    @if($activity->event)
                                        <br>
                                        <small class="badge bg-secondary">{{ $activity->event }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($activity->subject)
                                        <div>
                                            <strong>{{ class_basename($activity->subject_type) }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                ID: {{ $activity->subject_id }}
                                                @if(method_exists($activity->subject, 'getName'))
                                                    | {{ $activity->subject->getName() }}
                                                @endif
                                            </small>
                                        </div>
                                    @elseif($activity->subject_type)
                                        <div>
                                            <strong>{{ class_basename($activity->subject_type) }}</strong>
                                            <br>
                                            <small class="text-muted">ID: {{ $activity->subject_id }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($activity->properties && count($activity->properties) > 0)
                                        <button type="button" class="btn btn-sm btn-outline-info view-properties-btn" 
                                                data-activity-id="{{ $activity->id }}"
                                                data-description="{{ ucfirst($activity->description) }}"
                                                data-properties="{{ htmlspecialchars(json_encode($activity->properties, JSON_PRETTY_PRINT)) }}">
                                            <i class="fas fa-eye me-1"></i> View
                                        </button>
                                        <small class="d-block text-muted">
                                            {{ count($activity->properties) }} properties
                                        </small>
                                    @else
                                        <span class="text-muted">None</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.logs.show', $activity->id) }}" 
                                           class="btn btn-outline-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" 
                                                onclick="deleteLog({{ $activity->id }})" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <div class="text-muted">
                        <i class="fas fa-info-circle me-2"></i>
                        Showing <strong>{{ $activities->firstItem() }}</strong> to 
                        <strong>{{ $activities->lastItem() }}</strong> of 
                        <strong>{{ $activities->total() }}</strong> activities
                    </div>
                    <div>
                        {{ $activities->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-history fa-4x text-muted mb-3"></i>
                    <h4>No Activity Logs Found</h4>
                    <p class="text-muted">No activity logs match your search criteria.</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Top Users & Actions -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Top Active Users</h5>
                    </div>
                    <div class="card-body">
                        @if($stats['top_users']->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($stats['top_users'] as $item)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar-sm me-3">
                                        @if($item['user'] && $item['user']->name)
                                            {{ strtoupper(substr($item['user']->name, 0, 1)) }}
                                        @else
                                            <i class="fas fa-user"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <strong>{{ $item['user']?->name ?? 'Unknown User' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $item['user']?->email ?? 'No email' }}</small>
                                    </div>
                                </div>
                                <span class="badge bg-primary rounded-pill">{{ $item['count'] }}</span>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-muted mb-0">No user activity data available.</p>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Most Common Actions</h5>
                    </div>
                    <div class="card-body">
                        @if($stats['top_actions']->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($stats['top_actions'] as $action)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ ucfirst($action->description) }}</span>
                                <span class="badge bg-info rounded-pill">{{ $action->count }}</span>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-muted mb-0">No action data available.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Single Reusable Properties Modal (OUTSIDE THE LOOP) -->
<div class="modal fade" id="propertiesModal" tabindex="-1" aria-labelledby="propertiesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="propertiesModalLabel">Properties</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <pre class="bg-light p-3 rounded" style="max-height: 400px; overflow-y: auto;"><code id="propertiesContent"></code></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Clear Old Logs Modal -->
<div class="modal fade" id="clearOldModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Clear Old Activity Logs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.logs.clear-old') }}">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        This will delete activity logs older than the specified number of days.
                    </div>
                    
                    <div class="mb-3">
                        <label for="days" class="form-label">Delete logs older than (days)</label>
                        <input type="number" class="form-control" id="days" name="days" 
                               value="30" min="1" max="3650" required>
                        <small class="text-muted">Minimum: 1 day, Maximum: 10 years (3650 days)</small>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        This action cannot be undone. Deleted logs will be permanently removed.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Clear Old Logs</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function deleteLog(logId) {
        if (!confirm('Are you sure you want to delete this activity log?')) {
            return;
        }
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/logs/${logId}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
    
    // Handle properties modal - populate on click
    document.addEventListener('DOMContentLoaded', function() {
        const propertiesModal = document.getElementById('propertiesModal');
        const modalTitle = document.getElementById('propertiesModalLabel');
        const modalContent = document.getElementById('propertiesContent');
        
        // Handle all view properties buttons
        document.querySelectorAll('.view-properties-btn').forEach(button => {
            button.addEventListener('click', function() {
                const description = this.getAttribute('data-description');
                const properties = this.getAttribute('data-properties');
                
                // Update modal content
                modalTitle.textContent = 'Properties: ' + description;
                modalContent.textContent = properties;
                
                // Show the modal
                const modal = new bootstrap.Modal(propertiesModal);
                modal.show();
            });
        });
    });
    
    // Auto-submit filter form when select changes
    $('#causer_id, #log_name, #description, #subject_type, #event').change(function() {
        $('#filterForm').submit();
    });
    
    // Update date_to max value based on date_from
    $('#date_from').change(function() {
        $('#date_to').attr('min', $(this).val());
    });
    
    // Real-time statistics update (every 30 seconds)
    setInterval(function() {
        $.ajax({
            url: '{{ route("admin.logs.stats") }}',
            method: 'GET',
            success: function(data) {
                // Update today's count
                $('.card.bg-primary h3').text(data.today);
                $('.card.bg-success h3').text(data.yesterday || 0);
                $('.card.bg-info h3').text(data.this_week);
            }
        });
    }, 30000);
</script>

<style>
    .user-avatar-sm {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1rem;
        flex-shrink: 0;
    }
    
    .user-avatar-sm i {
        font-size: 1rem;
    }
    
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    
    pre code {
        font-size: 0.8rem;
        line-height: 1.4;
    }
    
    /* Ensure modal doesn't flicker */
    .modal.fade .modal-dialog {
        transition: transform 0.3s ease-out;
    }
    
    .modal-backdrop {
        transition: opacity 0.15s linear;
    }
    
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
        .d-flex.justify-content-between.align-items-center.mt-4 {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
    }
</style>
@endsection