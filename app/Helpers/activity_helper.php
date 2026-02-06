<?php
if (!function_exists('format_activity_properties')) {
    /**
     * Format activity properties for display
     */
    function format_activity_properties($properties, $format = 'array')
    {
        if (empty($properties)) {
            return $format === 'array' ? [] : '';
        }
        
        if ($format === 'json') {
            return json_encode($properties, JSON_PRETTY_PRINT);
        }
        
        $formatted = [];
        foreach ($properties as $key => $value) {
            $key = ucfirst(str_replace('_', ' ', $key));
            
            if (is_array($value) || is_object($value)) {
                $value = json_encode($value);
            } elseif (is_bool($value)) {
                $value = $value ? 'Yes' : 'No';
            }
            
            $formatted[$key] = $value;
        }
        
        return $formatted;
    }
}

if (!function_exists('get_activity_icon')) {
    /**
     * Get icon for activity type
     */
    function get_activity_icon($description)
    {
        $icons = [
            'created' => 'fas fa-plus-circle text-success',
            'updated' => 'fas fa-edit text-warning',
            'deleted' => 'fas fa-trash text-danger',
            'logged_in' => 'fas fa-sign-in-alt text-primary',
            'logged_out' => 'fas fa-sign-out-alt text-secondary',
            'password_reset' => 'fas fa-key text-info',
            'profile_updated' => 'fas fa-user-edit text-info',
            'setting_updated' => 'fas fa-cog text-warning',
            'user_created' => 'fas fa-user-plus text-success',
            'user_updated' => 'fas fa-user-edit text-warning',
            'user_deleted' => 'fas fa-user-times text-danger',
            'visitor_checked_in' => 'fas fa-user-check text-success',
            'visitor_checked_out' => 'fas fa-user-times text-secondary',
        ];
        
        return $icons[$description] ?? 'fas fa-circle text-muted';
    }
}