<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

class SystemSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'display_name',
        'description',
        'data_type',
        'input_type',
        'options',
        'category',
        'subcategory',
        'sort_order',
        'is_public',
        'is_encrypted',
        'is_required',
        'validation_rules',
        'metadata',
        'module',
        'is_system',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'options' => 'array',
        'metadata' => 'array',
        'is_public' => 'boolean',
        'is_encrypted' => 'boolean',
        'is_required' => 'boolean',
        'is_system' => 'boolean',
        'sort_order' => 'integer'
    ];

    protected $hidden = [
        'is_encrypted',
        'created_by',
        'updated_by'
    ];

    // Cache duration in minutes
    const CACHE_DURATION = 60;
    const CACHE_KEY_PREFIX = 'system_setting_';

    // Accessor/Mutator for encrypted values
    public function getValueAttribute($value)
    {
        if ($this->is_encrypted && !empty($value)) {
            try {
                return Crypt::decryptString($value);
            } catch (\Exception $e) {
                return null;
            }
        }
        
        // Convert value based on data type
        return $this->castValue($value);
    }

    public function setValueAttribute($value)
    {
        if ($this->is_encrypted && !empty($value)) {
            $value = Crypt::encryptString($value);
        }
        
        $this->attributes['value'] = $value;
    }

    // Cast value based on data type
    protected function castValue($value)
    {
        if (is_null($value)) {
            return null;
        }

        switch ($this->data_type) {
            case 'integer':
                return (int) $value;
            case 'float':
                return (float) $value;
            case 'boolean':
                return filter_var($value, FILTER_VALIDATE_BOOLEAN);
            case 'array':
                return explode(',', $value);
            case 'json':
                return json_decode($value, true);
            case 'datetime':
            case 'date':
            case 'time':
                // Return as Carbon instance
                return \Carbon\Carbon::parse($value);
            default:
                return (string) $value;
        }
    }

    // Static methods for easy access
    public static function getValue($key, $default = null)
    {
        $cacheKey = self::CACHE_KEY_PREFIX . $key;
        
        // Try to get from cache first
        $value = Cache::remember($cacheKey, self::CACHE_DURATION, function () use ($key, $default) {
            $setting = self::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
        
        return $value;
    }

    public static function setValue($key, $value, $attributes = [])
    {
        $cacheKey = self::CACHE_KEY_PREFIX . $key;
        
        $setting = self::updateOrCreate(
            ['key' => $key],
            array_merge([
                'value' => $value,
                'updated_by' => auth()->id() ?? null
            ], $attributes)
        );
        
        // Clear cache
        Cache::forget($cacheKey);
        
        return $setting;
    }

    public static function getByCategory($category, $subcategory = null)
    {
        $cacheKey = self::CACHE_KEY_PREFIX . "category_{$category}_" . ($subcategory ?? 'all');
        
        return Cache::remember($cacheKey, self::CACHE_DURATION, function () use ($category, $subcategory) {
            $query = self::where('category', $category);
            
            if ($subcategory) {
                $query->where('subcategory', $subcategory);
            }
            
            return $query->orderBy('sort_order')->get()->mapWithKeys(function ($item) {
                return [$item->key => $item->value];
            })->toArray();
        });
    }

    public static function getAllSettings($module = null)
    {
        $cacheKey = self::CACHE_KEY_PREFIX . 'all_' . ($module ?? 'global');
        
        return Cache::remember($cacheKey, self::CACHE_DURATION, function () use ($module) {
            $query = self::query();
            
            if ($module) {
                $query->where('module', $module);
            }
            
            return $query->orderBy('category')
                ->orderBy('subcategory')
                ->orderBy('sort_order')
                ->get()
                ->groupBy(['category', 'subcategory']);
        });
    }

    // Helper methods for specific settings
    public static function getBusinessHours()
    {
        $hours = self::getValue('business_hours', [
            'monday' => ['08:00', '17:00'],
            'tuesday' => ['08:00', '17:00'],
            'wednesday' => ['08:00', '17:00'],
            'thursday' => ['08:00', '17:00'],
            'friday' => ['08:00', '17:00'],
            'saturday' => null,
            'sunday' => null,
            'holidays' => []
        ]);
        
        return $hours;
    }

    public static function getNotificationSettings()
    {
        return [
            'email_on_checkin' => self::getValue('visitor.notification.checkin_email', true),
            'email_on_checkout' => self::getValue('visitor.notification.checkout_email', false),
            'sms_on_checkin' => self::getValue('visitor.notification.checkin_sms', false),
            'desktop_notification' => self::getValue('desktop_notification', true),
            'notification_sound' => self::getValue('notification_sound', true),
        ];
    }

    public static function getVisitorSettings()
    {
        return [
            'max_daily_visitors' => self::getValue('visitor.max_daily_visitors', 100),
            'max_visitor_duration' => self::getValue('visitor.max_visitor_duration', 240), // minutes
            'require_id_verification' => self::getValue('visitor.require_id_verification', false),
            'require_photo_capture' => self::getValue('visitor.require_photo_on_checkin', true),
            'auto_checkout_after_hours' => self::getValue('visitor.auto_checkout_after_hours', 8),
            'checkout_reminder_interval' => self::getValue('visitor.checkout_reminder_interval', 30), // minutes
            'default_visit_type' => self::getValue('visitor.default_visit_type', 'official'),
            'max_waiting_time_minutes' => self::getValue('visitor.max_waiting_time_minutes', 60),
            'notify_on_long_wait' => self::getValue('visitor.notify_on_long_wait', true),
            'long_wait_threshold_minutes' => self::getValue('visitor.long_wait_threshold_minutes', 30),
            'tag_validity_hours' => self::getValue('visitor.tag_validity_hours', 8),
            'auto_checkout_enabled' => self::getValue('visitor.auto_checkout_enabled', true),
        ];
    }

    // Check if setting is valid
    public function isValid()
    {
        if ($this->is_required && empty($this->value)) {
            return false;
        }
        
        return true;
    }

    // Clear all settings cache
    public static function clearCache()
    {
        // Get all cache keys with prefix
        $keys = Cache::getStore() instanceof \Illuminate\Cache\TaggableStore 
            ? Cache::tags([self::CACHE_KEY_PREFIX])->flush()
            : Cache::flush();
        
        return true;
    }

    // Scope queries
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopeModule($query, $module)
    {
        return $query->where('module', $module);
    }

    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeSystem($query, $isSystem = true)
    {
        return $query->where('is_system', $isSystem);
    }

    public function scopeEditable($query)
    {
        return $query->where('is_system', false);
    }

    // Relationship methods
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}