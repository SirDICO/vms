@extends('layouts.app')

@section('title', 'Edit Setting - Admin Dashboard')

@section('page-title', 'Edit Setting: ' . $setting->display_name)
@section('page-description', 'Update configuration setting')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Setting Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.update', $setting->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Setting Key:</strong> <code>{{ $setting->key }}</code>
                        @if($setting->is_system)
                            <span class="badge bg-warning ms-2">System Setting</span>
                        @endif
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="display_name" class="form-label">Display Name *</label>
                            <input type="text" class="form-control @error('display_name') is-invalid @enderror" 
                                   id="display_name" name="display_name" value="{{ old('display_name', $setting->display_name) }}" required>
                            @error('display_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category *</label>
                            <input type="text" class="form-control @error('category') is-invalid @enderror" 
                                   id="category" name="category" value="{{ old('category', $setting->category) }}" required>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="2">{{ old('description', $setting->description) }}</textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="data_type" class="form-label">Data Type *</label>
                            <select class="form-select @error('data_type') is-invalid @enderror" 
                                    id="data_type" name="data_type" required {{ $setting->is_system ? 'disabled' : '' }}>
                                <option value="">Select Data Type</option>
                                @foreach($dataTypes as $type)
                                    <option value="{{ $type }}" {{ old('data_type', $setting->data_type) == $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                @endforeach
                            </select>
                            @if($setting->is_system)
                                <input type="hidden" name="data_type" value="{{ $setting->data_type }}">
                            @endif
                            @error('data_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="input_type" class="form-label">Input Type *</label>
                            <select class="form-select @error('input_type') is-invalid @enderror" 
                                    id="input_type" name="input_type" required {{ $setting->is_system ? 'disabled' : '' }}>
                                <option value="">Select Input Type</option>
                                @foreach($inputTypes as $type)
                                    <option value="{{ $type }}" {{ old('input_type', $setting->input_type) == $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                @endforeach
                            </select>
                            @if($setting->is_system)
                                <input type="hidden" name="input_type" value="{{ $setting->input_type }}">
                            @endif
                            @error('input_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3" id="optionsField" style="display: none;">
                        <div class="col-12">
                            <label for="options" class="form-label">Options (JSON)</label>
                            <textarea class="form-control json-editor" id="options" name="options" rows="3" 
                                      {{ $setting->is_system ? 'readonly' : '' }}>
                                {{ old('options', $setting->options ? json_encode($setting->options, JSON_PRETTY_PRINT) : '') }}
                            </textarea>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="value" class="form-label">Value</label>
                        @if($setting->is_encrypted)
                            <div class="alert alert-warning">
                                <i class="fas fa-lock me-2"></i>
                                This value is encrypted. Enter a new value to change it.
                            </div>
                        @endif
                        <input type="text" class="form-control" id="value" name="value" 
                               value="{{ old('value', $setting->value) }}"
                               {{ $setting->is_system && $setting->is_encrypted ? 'readonly' : '' }}>
                    </div>
                    
                    <div class="mb-3">
                        <label for="validation_rules" class="form-label">Validation Rules</label>
                        <input type="text" class="form-control" id="validation_rules" name="validation_rules" 
                               value="{{ old('validation_rules', $setting->validation_rules) }}"
                               {{ $setting->is_system ? 'readonly' : '' }}>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_public" name="is_public" 
                                       {{ old('is_public', $setting->is_public) ? 'checked' : '' }}
                                       {{ $setting->is_system ? 'disabled' : '' }}>
                                <label class="form-check-label" for="is_public">
                                    Public Setting
                                </label>
                                @if($setting->is_system)
                                    <input type="hidden" name="is_public" value="{{ $setting->is_public ? '1' : '0' }}">
                                @endif
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_encrypted" name="is_encrypted" 
                                       {{ old('is_encrypted', $setting->is_encrypted) ? 'checked' : '' }}
                                       {{ $setting->is_system ? 'disabled' : '' }}>
                                <label class="form-check-label" for="is_encrypted">
                                    Encrypted Value
                                </label>
                                @if($setting->is_system)
                                    <input type="hidden" name="is_encrypted" value="{{ $setting->is_encrypted ? '1' : '0' }}">
                                @endif
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_required" name="is_required" 
                                       {{ old('is_required', $setting->is_required) ? 'checked' : '' }}
                                       {{ $setting->is_system ? 'disabled' : '' }}>
                                <label class="form-check-label" for="is_required">
                                    Required Field
                                </label>
                                @if($setting->is_system)
                                    <input type="hidden" name="is_required" value="{{ $setting->is_required ? '1' : '0' }}">
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Settings
                        </a>
                        <div class="d-flex gap-2">
                            @if(!$setting->is_system)
                                <form method="POST" action="{{ route('admin.settings.reset', $setting->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-warning" 
                                            onclick="return confirm('Reset to default value?')">
                                        <i class="fas fa-undo me-2"></i> Reset
                                    </button>
                                </form>
                            @endif
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Update Setting
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Danger Zone -->
        @if(!$setting->is_system)
        <div class="card mt-4 border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Danger Zone</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">
                    Deleting this setting will remove it from the system. This action cannot be undone.
                </p>
                <form method="POST" action="{{ route('admin.settings.destroy', $setting->id) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Are you sure you want to delete this setting?')">
                        <i class="fas fa-trash me-2"></i> Delete Setting
                    </button>
                </form>
            </div>
        </div>
        @endif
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