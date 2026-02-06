<?php
// app/Http\Controllers/Admin\SettingsController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Spatie\Activitylog\Models\Activity;

class SettingsController extends Controller
{
    /**
     * Display all system settings
     */
    public function index(Request $request)
    {
        $query = SystemSetting::orderBy('category')
            ->orderBy('sort_order')
            ->orderBy('key');
        
        // Apply filters
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('key', 'like', "%{$search}%")
                  ->orWhere('display_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('is_system')) {
            $query->where('is_system', $request->boolean('is_system'));
        }
        
        $settings = $query->get()->groupBy('category');
        
        $categories = SystemSetting::distinct()->whereNotNull('category')->pluck('category');
        $modules = SystemSetting::distinct()->whereNotNull('module')->pluck('module');
        
        return view('admin.settings.index', compact('settings', 'categories', 'modules'));
    }
    
    /**
     * Show the form for creating a new setting
     */
    public function create()
    {
        $dataTypes = ['string', 'integer', 'float', 'boolean', 'array', 'json', 'text', 'datetime', 'time', 'date'];
        $inputTypes = ['text', 'textarea', 'number', 'email', 'password', 'select', 'checkbox', 'radio', 'date', 'time', 'datetime-local', 'color', 'file', 'switch'];
        
        return view('admin.settings.create', compact('dataTypes', 'inputTypes'));
    }
    
    /**
     * Store a newly created setting
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'key' => ['required', 'string', 'max:255', 'unique:system_settings,key'],
            'display_name' => ['required', 'string', 'max:255'],
            'value' => ['nullable'],
            'description' => ['nullable', 'string'],
            'data_type' => ['required', 'string', 'in:string,integer,float,boolean,array,json,text,datetime,time,date'],
            'input_type' => ['required', 'string', 'in:text,textarea,number,email,password,select,checkbox,radio,date,time,datetime-local,color,file,switch'],
            'category' => ['required', 'string', 'max:100'],
            'subcategory' => ['nullable', 'string', 'max:100'],
            'module' => ['nullable', 'string', 'max:100'],
            'options' => ['nullable', 'json'],
            'sort_order' => ['nullable', 'integer'],
            'is_public' => ['boolean'],
            'is_encrypted' => ['boolean'],
            'is_required' => ['boolean'],
            'is_system' => ['boolean'],
            'validation_rules' => ['nullable', 'string'],
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $setting = SystemSetting::create([
            'key' => $request->key,
            'value' => $request->value,
            'display_name' => $request->display_name,
            'description' => $request->description,
            'data_type' => $request->data_type,
            'input_type' => $request->input_type,
            'category' => $request->category,
            'subcategory' => $request->subcategory,
            'module' => $request->module ?? 'core',
            'options' => $request->options ? json_decode($request->options, true) : null,
            'sort_order' => $request->sort_order ?? 0,
            'is_public' => $request->boolean('is_public'),
            'is_encrypted' => $request->boolean('is_encrypted'),
            'is_required' => $request->boolean('is_required'),
            'is_system' => $request->boolean('is_system'),
            'validation_rules' => $request->validation_rules,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);
        
        // Clear cache
        SystemSetting::clearCache();
        
        activity()
            ->causedBy(Auth::user())
            ->performedOn($setting)
            ->withProperties([
                'ip' => $request->ip(),
                'key' => $setting->key,
                'category' => $setting->category
            ])
            ->log('setting_created');
        
        return redirect()->route('admin.settings.index')
            ->with('success', 'Setting created successfully.');
    }
    
    /**
     * Show the form for editing a setting
     */
    public function edit($id)
    {
        $setting = SystemSetting::findOrFail($id);
        
        $dataTypes = ['string', 'integer', 'float', 'boolean', 'array', 'json', 'text', 'datetime', 'time', 'date'];
        $inputTypes = ['text', 'textarea', 'number', 'email', 'password', 'select', 'checkbox', 'radio', 'date', 'time', 'datetime-local', 'color', 'file', 'switch'];
        
        return view('admin.settings.edit', compact('setting', 'dataTypes', 'inputTypes'));
    }
    
    /**
     * Update a setting
     */
    public function update(Request $request, $id)
    {
        $setting = SystemSetting::findOrFail($id);
        
        // Prevent editing system settings if marked as system
        if ($setting->is_system && !Auth::user()->isAdmin()) {
            return redirect()->back()
                ->with('error', 'You cannot edit system settings.');
        }
        
        $validator = Validator::make($request->all(), [
            'display_name' => ['required', 'string', 'max:255'],
            'value' => ['nullable'],
            'description' => ['nullable', 'string'],
            'data_type' => ['required', 'string', 'in:string,integer,float,boolean,array,json,text,datetime,time,date'],
            'input_type' => ['required', 'string', 'in:text,textarea,number,email,password,select,checkbox,radio,date,time,datetime-local,color,file,switch'],
            'category' => ['required', 'string', 'max:100'],
            'subcategory' => ['nullable', 'string', 'max:100'],
            'module' => ['nullable', 'string', 'max:100'],
            'options' => ['nullable', 'json'],
            'sort_order' => ['nullable', 'integer'],
            'is_public' => ['boolean'],
            'is_encrypted' => ['boolean'],
            'is_required' => ['boolean'],
            'validation_rules' => ['nullable', 'string'],
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $oldValue = $setting->value;
        
        $setting->update([
            'value' => $request->value,
            'display_name' => $request->display_name,
            'description' => $request->description,
            'data_type' => $request->data_type,
            'input_type' => $request->input_type,
            'category' => $request->category,
            'subcategory' => $request->subcategory,
            'module' => $request->module ?? 'core',
            'options' => $request->options ? json_decode($request->options, true) : null,
            'sort_order' => $request->sort_order ?? 0,
            'is_public' => $request->boolean('is_public'),
            'is_encrypted' => $request->boolean('is_encrypted'),
            'is_required' => $request->boolean('is_required'),
            'validation_rules' => $request->validation_rules,
            'updated_by' => Auth::id(),
        ]);
        
        // Clear cache
        SystemSetting::clearCache();
        
        activity()
            ->causedBy(Auth::user())
            ->performedOn($setting)
            ->withProperties([
                'ip' => $request->ip(),
                'key' => $setting->key,
                'old_value' => $oldValue,
                'new_value' => $request->value
            ])
            ->log('setting_updated');
        
        return redirect()->route('admin.settings.index')
            ->with('success', 'Setting updated successfully.');
    }
    
    /**
     * Update multiple settings at once (bulk update)
     */
    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'settings' => 'required|array',
        ]);
        
        $updatedCount = 0;
        $updatedSettings = [];
        
        foreach ($request->settings as $key => $value) {
            $setting = SystemSetting::where('key', $key)->first();
            
            if ($setting && !$setting->is_system) {
                $oldValue = $setting->value;
                $setting->update([
                    'value' => $value,
                    'updated_by' => Auth::id()
                ]);
                
                $updatedCount++;
                $updatedSettings[$key] = [
                    'old' => $oldValue,
                    'new' => $value
                ];
            }
        }
        
        // Clear cache
        SystemSetting::clearCache();
        
        activity()
            ->causedBy(Auth::user())
            ->withProperties([
                'ip' => $request->ip(),
                'updated_count' => $updatedCount,
                'updated_settings' => array_keys($updatedSettings)
            ])
            ->log('settings_bulk_updated');
        
        return redirect()->back()
            ->with('success', "Updated {$updatedCount} settings successfully.");
    }
    
    /**
     * Delete a setting
     */
    public function destroy($id)
    {
        $setting = SystemSetting::findOrFail($id);
        
        // Prevent deletion of system settings
        if ($setting->is_system) {
            return redirect()->back()
                ->with('error', 'Cannot delete system settings.');
        }
        
        $settingName = $setting->display_name;
        $setting->delete();
        
        // Clear cache
        SystemSetting::clearCache();
        
        activity()
            ->causedBy(Auth::user())
            ->withProperties([
                'ip' => request()->ip(),
                'deleted_setting' => $settingName
            ])
            ->log('setting_deleted');
        
        return redirect()->route('admin.settings.index')
            ->with('success', "Setting '{$settingName}' deleted successfully.");
    }
    
    /**
     * Show setting history/audit log
     */
    public function history($id)
    {
        $setting = SystemSetting::with(['creator', 'updater'])->findOrFail($id);
        
        // Get activity logs for this setting
        $activities = activity()
            ->where('subject_type', SystemSetting::class)
            ->where('subject_id', $id)
            ->orWhere(function($query) use ($setting) {
                $query->where('description', 'like', '%setting%')
                      ->where('properties', 'like', '%"key":"' . $setting->key . '"%');
            })
            ->latest()
            ->paginate(20);
        
        return view('admin.settings.history', compact('setting', 'activities'));
    }
    
    /**
     * Reset a setting to its default value
     */
    public function reset($id)
    {
        $setting = SystemSetting::findOrFail($id);
        
        // Get default value based on key
        $defaultValue = $this->getDefaultValue($setting->key);
        
        if ($defaultValue !== null) {
            $oldValue = $setting->value;
            $setting->update([
                'value' => $defaultValue,
                'updated_by' => Auth::id()
            ]);
            
            // Clear cache
            SystemSetting::clearCache();
            
            activity()
                ->causedBy(Auth::user())
                ->performedOn($setting)
                ->withProperties([
                    'ip' => request()->ip(),
                    'old_value' => $oldValue,
                    'default_value' => $defaultValue
                ])
                ->log('setting_reset');
            
            return redirect()->back()
                ->with('success', "Setting reset to default value.");
        }
        
        return redirect()->back()
            ->with('error', 'No default value defined for this setting.');
    }
    
    /**
     * Get default value for a setting key
     */
    private function getDefaultValue($key)
    {
        $defaults = [
            'site_name' => 'Visitor Management System',
            'visitor.max_daily_visitors' => '100',
            'visitor.require_photo_on_checkin' => 'true',
            'visitor.require_id_verification' => 'false',
            'visitor.default_visit_type' => 'official',
            'visitor.max_waiting_time_minutes' => '60',
            'visitor.notify_on_long_wait' => 'true',
            'visitor.long_wait_threshold_minutes' => '30',
            'timezone' => 'UTC',
            'desktop_notification' => 'true',
            'notification_sound' => 'true',
        ];
        
        return $defaults[$key] ?? null;
    }
    
    /**
     * Export settings to JSON
     */
    public function export()
    {
        $settings = SystemSetting::where('is_system', false)
            ->get()
            ->map(function($setting) {
                return [
                    'key' => $setting->key,
                    'value' => $setting->value,
                    'display_name' => $setting->display_name,
                    'description' => $setting->description,
                    'data_type' => $setting->data_type,
                    'category' => $setting->category,
                    'module' => $setting->module
                ];
            });
        
        $fileName = 'system-settings-export-' . date('Y-m-d') . '.json';
        
        activity()
            ->causedBy(Auth::user())
            ->withProperties(['export_type' => 'settings_json'])
            ->log('settings_exported');
        
        return response()->json($settings, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
    
    /**
     * Import settings from JSON
     */
    public function import(Request $request)
    {
        $request->validate([
            'settings_file' => 'required|file|mimes:json,txt|max:2048',
        ]);
        
        $file = $request->file('settings_file');
        $content = file_get_contents($file->getRealPath());
        $settings = json_decode($content, true);
        
        if (!is_array($settings)) {
            return redirect()->back()
                ->with('error', 'Invalid JSON format.');
        }
        
        $importedCount = 0;
        $updatedCount = 0;
        
        foreach ($settings as $settingData) {
            if (!isset($settingData['key'])) {
                continue;
            }
            
            $existing = SystemSetting::where('key', $settingData['key'])->first();
            
            if ($existing) {
                // Update existing setting
                $existing->update([
                    'value' => $settingData['value'] ?? $existing->value,
                    'display_name' => $settingData['display_name'] ?? $existing->display_name,
                    'description' => $settingData['description'] ?? $existing->description,
                    'updated_by' => Auth::id()
                ]);
                $updatedCount++;
            } else {
                // Create new setting
                SystemSetting::create([
                    'key' => $settingData['key'],
                    'value' => $settingData['value'] ?? '',
                    'display_name' => $settingData['display_name'] ?? $settingData['key'],
                    'description' => $settingData['description'] ?? '',
                    'data_type' => $settingData['data_type'] ?? 'string',
                    'input_type' => 'text',
                    'category' => $settingData['category'] ?? 'general',
                    'module' => $settingData['module'] ?? 'core',
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
                $importedCount++;
            }
        }
        
        // Clear cache
        SystemSetting::clearCache();
        
        activity()
            ->causedBy(Auth::user())
            ->withProperties([
                'ip' => $request->ip(),
                'imported_count' => $importedCount,
                'updated_count' => $updatedCount
            ])
            ->log('settings_imported');
        
        return redirect()->route('admin.settings.index')
            ->with('success', "Imported {$importedCount} new settings and updated {$updatedCount} existing settings.");
    }
    
    /**
     * Clear settings cache
     */
    public function clearCache()
    {
        SystemSetting::clearCache();
        
        activity()
            ->causedBy(Auth::user())
            ->withProperties(['ip' => request()->ip()])
            ->log('settings_cache_cleared');
        
        return redirect()->back()
            ->with('success', 'Settings cache cleared successfully.');
    }
}