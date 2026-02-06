<?php
namespace App\Providers;

use App\Models\SystemSetting;
use Illuminate\Support\ServiceProvider;

class SettingsServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Register settings facade
        $this->app->singleton('settings', function ($app) {
            return new SystemSetting;
        });
    }

    public function boot()
    {
        // Load settings into config if table exists
        try {
            if (\Schema::hasTable('system_settings')) {
                $this->loadSettingsIntoConfig();
            }
        } catch (\Exception $e) {
            // Table might not exist during migration
        }
    }

    protected function loadSettingsIntoConfig()
    {
        $settings = SystemSetting::all();
        
        foreach ($settings as $setting) {
            // Store setting in config
            config(['settings.' . $setting->key => $setting->value]);
        }
        
        // Set timezone from settings
        $timezone = setting('timezone', config('app.timezone'));
        config(['app.timezone' => $timezone]);
        
        // Set mail from address
        $mailFromAddress = setting('mail_from_address', config('mail.from.address'));
        $mailFromName = setting('mail_from_name', config('mail.from.name'));
        
        config([
            'mail.from.address' => $mailFromAddress,
            'mail.from.name' => $mailFromName
        ]);
    }
}