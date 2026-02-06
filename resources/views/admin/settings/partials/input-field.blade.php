@php
    $fieldName = "settings[{$setting->key}]";
    $fieldId = "setting_{$setting->key}";
    $value = old("settings.{$setting->key}", $setting->value);
    
    // Handle different data types
    switch($setting->data_type) {
        case 'boolean':
            $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
            break;
        case 'integer':
        case 'float':
            $value = (string) $value;
            break;
        case 'json':
            if (is_array($value) || is_object($value)) {
                $value = json_encode($value, JSON_PRETTY_PRINT);
            }
            break;
    }
@endphp

@switch($setting->input_type)
    @case('textarea')
        <textarea class="form-control @if($setting->data_type == 'json') json-editor @endif" 
                  id="{{ $fieldId }}" 
                  name="{{ $fieldName }}" 
                  rows="4"
                  @if($setting->is_required) required @endif>{{ $value }}</textarea>
        @if($setting->data_type == 'json')
        <div class="input-group mt-2">
            <button type="button" class="btn btn-sm btn-outline-secondary json-preview">
                <i class="fas fa-eye me-1"></i>
                <span>Pretty</span>
            </button>
        </div>
        @endif
        @break
    
    @case('select')
        <select class="form-select" 
                id="{{ $fieldId }}" 
                name="{{ $fieldName }}"
                @if($setting->is_required) required @endif>
            @if(!$setting->is_required)
                <option value="">-- Select --</option>
            @endif
            @if($setting->options && is_array($setting->options))
                @foreach($setting->options as $optionValue => $optionLabel)
                    <option value="{{ $optionValue }}" {{ $value == $optionValue ? 'selected' : '' }}>
                        {{ $optionLabel }}
                    </option>
                @endforeach
            @else
                <option value="true" {{ $value == 'true' ? 'selected' : '' }}>True</option>
                <option value="false" {{ $value == 'false' ? 'selected' : '' }}>False</option>
            @endif
        </select>
        @break
    
    @case('checkbox')
        <div class="form-check">
            <input class="form-check-input" 
                   type="checkbox" 
                   id="{{ $fieldId }}" 
                   name="{{ $fieldName }}"
                   value="true"
                   {{ $value ? 'checked' : '' }}>
            <label class="form-check-label" for="{{ $fieldId }}">
                Enabled
            </label>
            <input type="hidden" name="{{ $fieldName }}" value="false">
        </div>
        @break
    
    @case('radio')
        @if($setting->options && is_array($setting->options))
            @foreach($setting->options as $optionValue => $optionLabel)
                <div class="form-check">
                    <input class="form-check-input" 
                           type="radio" 
                           id="{{ $fieldId }}_{{ $optionValue }}" 
                           name="{{ $fieldName }}"
                           value="{{ $optionValue }}"
                           {{ $value == $optionValue ? 'checked' : '' }}>
                    <label class="form-check-label" for="{{ $fieldId }}_{{ $optionValue }}">
                        {{ $optionLabel }}
                    </label>
                </div>
            @endforeach
        @endif
        @break
    
    @case('switch')
        <div class="form-check form-switch boolean-switch" data-setting-id="{{ $setting->id }}">
            <input class="form-check-input" 
                   type="checkbox" 
                   role="switch" 
                   id="{{ $fieldId }}" 
                   name="{{ $fieldName }}_switch"
                   {{ $value ? 'checked' : '' }}>
            <label class="form-check-label" for="{{ $fieldId }}">
                {{ $value ? 'Enabled' : 'Disabled' }}
            </label>
            <input type="hidden" 
                   name="{{ $fieldName }}" 
                   value="{{ $value ? 'true' : 'false' }}">
        </div>
        @break
    
    @case('file')
        <input type="file" 
               class="form-control" 
               id="{{ $fieldId }}" 
               name="{{ $fieldName }}_file">
        @if($value)
            <small class="text-muted mt-2 d-block">
                Current: {{ basename($value) }}
            </small>
            <input type="hidden" name="{{ $fieldName }}" value="{{ $value }}">
        @endif
        @break
    
    @case('color')
        <div class="input-group">
            <input type="color" 
                   class="form-control form-control-color" 
                   id="{{ $fieldId }}" 
                   name="{{ $fieldName }}"
                   value="{{ $value }}"
                   @if($setting->is_required) required @endif>
            <input type="text" 
                   class="form-control" 
                   value="{{ $value }}"
                   onchange="document.getElementById('{{ $fieldId }}').value = this.value">
        </div>
        @break
    
    @case('date')
    @case('time')
    @case('datetime-local')
        <input type="{{ $setting->input_type }}" 
               class="form-control" 
               id="{{ $fieldId }}" 
               name="{{ $fieldName }}"
               value="{{ $value }}"
               @if($setting->is_required) required @endif>
        @break
    
    @case('password')
        <input type="password" 
               class="form-control encrypted-value" 
               id="{{ $fieldId }}" 
               name="{{ $fieldName }}"
               value="{{ $value }}"
               @if($setting->is_required) required @endif
               autocomplete="new-password">
        @break
    
    @default
        <input type="{{ $setting->input_type }}" 
               class="form-control" 
               id="{{ $fieldId }}" 
               name="{{ $fieldName }}"
               value="{{ $value }}"
               @if($setting->is_required) required @endif
               @if($setting->input_type == 'number') step="any" @endif>
@endswitch