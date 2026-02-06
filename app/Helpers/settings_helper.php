<?php
// app/Helpers/settings_helper.php
if (!function_exists('setting')) {
    /**
     * Get or set a system setting
     * 
     * @param string|array $key
     * @param mixed $default
     * @return mixed
     */
    function setting($key = null, $default = null)
    {
        if (is_null($key)) {
            return app('settings');
        }
        
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                \App\Models\SystemSetting::setValue($k, $v);
            }
            return true;
        }
        
        return \App\Models\SystemSetting::getValue($key, $default);
    }
}

if (!function_exists('visitor_settings')) {
    /**
     * Get all visitor-related settings
     */
    function visitor_settings()
    {
        return \App\Models\SystemSetting::getVisitorSettings();
    }
}

if (!function_exists('business_hours')) {
    /**
     * Get business hours settings
     */
    function business_hours()
    {
        return \App\Models\SystemSetting::getBusinessHours();
    }
}

if (!function_exists('notification_settings')) {
    /**
     * Get notification settings
     */
    function notification_settings()
    {
        return \App\Models\SystemSetting::getNotificationSettings();
    }
}