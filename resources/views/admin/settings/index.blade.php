@extends('layouts.app')

@section('title', 'System Settings - Admin Dashboard')

@section('page-title', 'System Settings')
@section('page-description', 'Manage application configuration')

@section('header-actions')
    <a href="{{ route('admin.settings.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle me-2"></i> Add Setting
    </a>
    <div class="btn-group">
        <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-file-export me-2"></i> Export/Import
        </button>
        <div class="dropdown-menu">
            <a href="{{ route('admin.settings.export') }}" class="dropdown-item">
                <i class="fas fa-download me-2"></i> Export to JSON
            </a>
            <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-upload me-2"></i> Import from JSON
            </a>
        </div>
    </div>
    <form method="POST" action="{{ route('admin.settings.clear-cache') }}" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-warning">
            <i class="fas fa-sync-alt me-2"></i> Clear Cache
        </button>
    </form>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Filters Card -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.settings.index') }}" id="filterForm">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Key, Name, Description...">
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                        {{ ucfirst($category) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="module" class="form-label">Module</label>
                            <select class="form-select" id="module" name="module">
                                <option value="">All Modules</option>
                                @foreach($modules as $module)
                                    <option value="{{ $module }}" {{ request('module') == $module ? 'selected' : '' }}>
                                        {{ ucfirst($module) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3 d-flex align-items-end">
                            <div class="d-flex gap-2 w-100">
                                <button type="submit" class="btn btn-primary flex-fill">
                                    <i class="fas fa-filter me-2"></i> Filter
                                </button>
                                <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Bulk Update Form -->
        <form method="POST" action="{{ route('admin.settings.bulk-update') }}" id="bulkUpdateForm">
            @csrf
            
            <!-- Settings Display -->
            @if($settings->count() > 0)
                @foreach($settings as $category => $categorySettings)
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-folder me-2"></i>
                            {{ ucfirst($category) }} Settings
                        </h5>
                        <span class="badge bg-primary">{{ $categorySettings->count() }} settings</span>
                    </div>
                    <div class="card-body">
                        @foreach($categorySettings->groupBy('subcategory') as $subcategory => $subSettings)
                            @if($subcategory)
                            <h6 class="mt-3 mb-3 border-bottom pb-2">
                                <i class="fas fa-folder-open me-2"></i>
                                {{ ucfirst($subcategory) }}
                            </h6>
                            @endif
                            
                            <div class="row">
                                @foreach($subSettings as $setting)
                                <div class="col-md-6 mb-4">
                                    <div class="setting-card card h-100 {{ $setting->is_system ? 'border-warning' : '' }}">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div>
                                                    <h6 class="card-title mb-1">
                                                        {{ $setting->display_name }}
                                                        @if($setting->is_system)
                                                            <span class="badge bg-warning ms-2">System</span>
                                                        @endif
                                                        @if($setting->is_encrypted)
                                                            <span class="badge bg-info ms-1">Encrypted</span>
                                                        @endif
                                                    </h6>
                                                    <small class="text-muted">
                                                        <code>{{ $setting->key }}</code>
                                                    </small>
                                                </div>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                            type="button" data-bs-toggle="dropdown">
                                                        <i class="fas fa-cog"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <a href="{{ route('admin.settings.edit', $setting->id) }}" 
                                                           class="dropdown-item">
                                                            <i class="fas fa-edit me-2"></i> Edit
                                                        </a>
                                                        <a href="{{ route('admin.settings.history', $setting->id) }}" 
                                                           class="dropdown-item">
                                                            <i class="fas fa-history me-2"></i> History
                                                        </a>
                                                        @if(!$setting->is_system)
                                                            <div class="dropdown-divider"></div>
                                                            <form method="POST" 
                                                                  action="{{ route('admin.settings.destroy', $setting->id) }}"
                                                                  class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" 
                                                                        class="dropdown-item text-danger"
                                                                        onclick="return confirm('Delete this setting?')">
                                                                    <i class="fas fa-trash me-2"></i> Delete
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <p class="card-text small text-muted mb-3">
                                                {{ $setting->description }}
                                            </p>
                                            
                                            <div class="setting-input">
                                                @include('admin.settings.partials.input-field', ['setting' => $setting])
                                            </div>
                                            
                                            @if($setting->validation_rules)
                                            <small class="text-muted d-block mt-2">
                                                <i class="fas fa-check-circle me-1"></i>
                                                Validation: {{ $setting->validation_rules }}
                                            </small>
                                            @endif
                                            
                                            <small class="text-muted d-block mt-2">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Type: {{ $setting->data_type }} | 
                                                Module: {{ $setting->module }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
                
                <!-- Bulk Update Button -->
                <div class="card">
                    <div class="card-body text-center">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i> Save All Changes
                        </button>
                        <small class="d-block text-muted mt-2">
                            Changes will be applied immediately after saving
                        </small>
                    </div>
                </div>
            @else
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-cogs fa-4x text-muted mb-4"></i>
                    <h4>No Settings Found</h4>
                    <p class="text-muted">No settings match your search criteria.</p>
                    <a href="{{ route('admin.settings.create') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-plus-circle me-2"></i> Create Your First Setting
                    </a>
                </div>
            </div>
            @endif
        </form>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.settings.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Import settings from a JSON file. Existing settings will be updated, new ones will be created.
                    </div>
                    
                    <div class="mb-3">
                        <label for="settings_file" class="form-label">JSON File</label>
                        <input type="file" class="form-control" id="settings_file" name="settings_file" accept=".json,.txt" required>
                        <small class="text-muted">Max file size: 2MB. JSON format expected.</small>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Warning:</strong> This will overwrite existing settings with matching keys.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Import Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Auto-submit filter form when select changes
        $('#category, #module').change(function() {
            $('#filterForm').submit();
        });
        
        // Show/hide options field based on input type
        function toggleOptionsField(inputType, optionsField) {
            const showFor = ['select', 'radio', 'checkbox'];
            if (showFor.includes(inputType)) {
                optionsField.show();
            } else {
                optionsField.hide();
            }
        }
        
        // Initialize for existing settings
        $('select[name$="[input_type]"]').each(function() {
            const optionsField = $(this).closest('.row').find('textarea[name$="[options]"]').closest('.mb-3');
            toggleOptionsField($(this).val(), optionsField);
        });
        
        // Handle change event
        $(document).on('change', 'select[name$="[input_type]"]', function() {
            const optionsField = $(this).closest('.row').find('textarea[name$="[options]"]').closest('.mb-3');
            toggleOptionsField($(this).val(), optionsField);
        });
        
        // Show encrypted values warning
        $('.encrypted-value').each(function() {
            $(this).attr('type', 'password');
            $(this).after('<small class="text-muted ms-2"><i class="fas fa-lock"></i> Encrypted value</small>');
        });
        
        // Form submission loading state
        $('#bulkUpdateForm').submit(function() {
            $(this).find('button[type="submit"]').html('<i class="fas fa-spinner fa-spin me-2"></i>Saving...');
            $(this).find('button[type="submit"]').prop('disabled', true);
        });
        
        // Toggle boolean switches
        $('.boolean-switch').change(function() {
            const settingId = $(this).data('setting-id');
            const value = $(this).is(':checked') ? 'true' : 'false';
            
            // Update hidden input
            $(this).closest('.setting-card').find('input[type="hidden"]').val(value);
        });
        
        // Preview JSON in textarea
        $('.json-preview').click(function() {
            const textarea = $(this).closest('.input-group').find('textarea');
            try {
                const json = JSON.parse(textarea.val());
                textarea.val(JSON.stringify(json, null, 2));
                $(this).find('i').toggleClass('fa-eye fa-eye-slash');
                $(this).find('span').text($(this).find('span').text() === 'Pretty' ? 'Compact' : 'Pretty');
            } catch (e) {
                alert('Invalid JSON format');
            }
        });
    });
</script>

<style>
    .setting-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .setting-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .setting-card.border-warning {
        border-left: 4px solid #ffc107;
    }
    
    .boolean-switch {
        width: 60px;
        height: 34px;
    }
    
    .boolean-switch .form-check-input {
        width: 60px;
        height: 34px;
    }
    
    .json-editor {
        font-family: 'Courier New', monospace;
        font-size: 0.9rem;
    }
</style>
@endsection