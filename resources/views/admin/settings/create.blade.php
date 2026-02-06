@extends('layouts.app')

@section('title', 'Add System Setting - Admin Dashboard')

@section('page-title', 'Add New System Setting')
@section('page-description', 'Create a new configuration setting')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Setting Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.store') }}" id="createSettingForm">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="key" class="form-label">Setting Key *</label>
                            <input type="text" class="form-control @error('key') is-invalid @enderror" 
                                   id="key" name="key" value="{{ old('key') }}" required>
                            <small class="text-muted">Unique identifier (e.g., "site.name", "visitor.max_daily")</small>
                            @error('key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="display_name" class="form-label">Display Name *</label>
                            <input type="text" class="form-control @error('display_name') is-invalid @enderror" 
                                   id="display_name" name="display_name" value="{{ old('display_name') }}" required>
                            <small class="text-muted">User-friendly name for display</small>
                            @error('display_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="2">{{ old('description') }}</textarea>
                        <small class="text-muted">Brief description of what this setting controls</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category *</label>
                            <input type="text" class="form-control @error('category') is-invalid @enderror" 
                                   id="category" name="category" value="{{ old('category') }}" required>
                            <small class="text-muted">Group setting (e.g., "general", "visitors", "email")</small>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="subcategory" class="form-label">Subcategory</label>
                            <input type="text" class="form-control" id="subcategory" name="subcategory" value="{{ old('subcategory') }}">
                            <small class="text-muted">Optional sub-group (e.g., "checkin", "limits")</small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="module" class="form-label">Module</label>
                            <input type="text" class="form-control" id="module" name="module" value="{{ old('module', 'core') }}">
                            <small class="text-muted">Module/feature this belongs to</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="sort_order" class="form-label">Sort Order</label>
                            <input type="number" class="form-control" id="sort_order" name="sort_order" 
                                   value="{{ old('sort_order', 0) }}" min="0">
                            <small class="text-muted">Display order within category</small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="data_type" class="form-label">Data Type *</label>
                            <select class="form-select @error('data_type') is-invalid @enderror" 
                                    id="data_type" name="data_type" required>
                                <option value="">Select Data Type</option>
                                @foreach($dataTypes as $type)
                                    <option value="{{ $type }}" {{ old('data_type') == $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('data_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="input_type" class="form-label">Input Type *</label>
                            <select class="form-select @error('input_type') is-invalid @enderror" 
                                    id="input_type" name="input_type" required>
                                <option value="">Select Input Type</option>
                                @foreach($inputTypes as $type)
                                    <option value="{{ $type }}" {{ old('input_type') == $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('input_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3" id="optionsField" style="display: none;">
                        <div class="col-12">
                            <label for="options" class="form-label">Options (JSON)</label>
                            <textarea class="form-control json-editor" id="options" name="options" rows="3">{{ old('options') }}</textarea>
                            <small class="text-muted">
                                JSON array for select/radio options. Format: {"value1": "Label 1", "value2": "Label 2"}
                            </small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="value" class="form-label">Default Value</label>
                        <input type="text" class="form-control" id="value" name="value" value="{{ old('value') }}">
                        <small class="text-muted">Initial value for this setting</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="validation_rules" class="form-label">Validation Rules</label>
                        <input type="text" class="form-control" id="validation_rules" name="validation_rules" 
                               value="{{ old('validation_rules') }}">
                        <small class="text-muted">Laravel validation rules (e.g., "required|email|max:255")</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_public" name="is_public" 
                                       {{ old('is_public') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_public">
                                    Public Setting
                                </label>
                                <small class="d-block text-muted">Accessible via API</small>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_encrypted" name="is_encrypted" 
                                       {{ old('is_encrypted') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_encrypted">
                                    Encrypted Value
                                </label>
                                <small class="d-block text-muted">Encrypt value in database</small>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_required" name="is_required" 
                                       {{ old('is_required') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_required">
                                    Required Field
                                </label>
                                <small class="d-block text-muted">Must have a value</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_system" name="is_system" 
                                   {{ old('is_system') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_system">
                                System Setting
                            </label>
                            <small class="d-block text-muted">
                                System settings cannot be deleted and have restricted editing
                            </small>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Settings
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Create Setting
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Show/hide options field based on input type
        function toggleOptionsField() {
            const inputType = $('#input_type').val();
            const showFor = ['select', 'radio', 'checkbox'];
            
            if (showFor.includes(inputType)) {
                $('#optionsField').slideDown();
            } else {
                $('#optionsField').slideUp();
            }
        }
        
        // Initialize
        toggleOptionsField();
        
        // Handle change event
        $('#input_type').change(toggleOptionsField);
        
        // Auto-generate key from display name
        $('#display_name').on('blur', function() {
            if (!$('#key').val() && $(this).val()) {
                let key = $(this).val()
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '.')
                    .replace(/^\.+|\.+$/g, '');
                $('#key').val(key);
            }
        });
        
        // Form submission loading state
        $('#createSettingForm').submit(function() {
            $(this).find('button[type="submit"]').html('<i class="fas fa-spinner fa-spin me-2"></i>Creating...');
            $(this).find('button[type="submit"]').prop('disabled', true);
        });
        
        // Preview JSON in options field
        $('#options').on('focus', function() {
            try {
                const json = JSON.parse($(this).val());
                $(this).val(JSON.stringify(json, null, 2));
            } catch (e) {
                // Not valid JSON, leave as is
            }
        });
    });
</script>
@endsection