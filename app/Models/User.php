<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\CausesActivity;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'staff_id',
        'email',
        'password',
        'rank',
        'appointment',
        'phone',
        'office_phone_number',
        'department',
        'user_type',
        'is_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function visitorsToSee()
    {
        return $this->hasMany(Visitor::class, 'to_see_user_id');
    }

    public function checkedInVisitors()
    {
        return $this->hasMany(Visitor::class, 'checked_in_by');
    }

    public function checkedOutVisitors()
    {
        return $this->hasMany(Visitor::class, 'checked_out_by');
    }

    public function meetingNotes()
    {
        return $this->hasMany(MeetingNote::class, 'office_holder_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function visitorLogs()
    {
        return $this->hasMany(VisitorLog::class);
    }

    // Helper Methods
    public function isAdmin()
    {
        return $this->user_type === 'admin';
    }

    public function isReceptionist()
    {
        return $this->user_type === 'receptionist';
    }

    public function isOfficeHolder()
    {
        return $this->user_type === 'office_holder';
    }

    public function getFullTitleAttribute()
    {
        $title = '';
        if ($this->rank) {
            $title .= $this->rank . ' ';
        }
        $title .= $this->name;
        if ($this->appointment) {
            $title .= ' (' . $this->appointment . ')';
        }
        return $title;
    }

    public function getContactInfoAttribute()
    {
        $info = [];
        if ($this->phone) {
            $info[] = 'Mobile: ' . $this->phone;
        }
        if ($this->office_phone_number) {
            $info[] = 'Office: ' . $this->office_phone_number;
        }
        return implode(' | ', $info);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfficeHolders($query)
    {
        return $query->where('user_type', 'office_holder');
    }

    public function scopeReceptionists($query)
    {
        return $query->where('user_type', 'receptionist');
    }

    public function scopeAdmins($query)
    {
        return $query->where('user_type', 'admin');
    }

    public function scopeByDepartment($query, $department)
    {
        return $query->where('department', $department);
    }

    // For displaying in dropdowns
    public function getSelectOptionAttribute()
    {
        return $this->full_title . ' - ' . $this->department;
    }

     // Activity log configuration
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'staff_id', 'user_type', 'is_active', 'department'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "User {$eventName}");
    }
}