<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Visitor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'visitor_code',
        'full_name',
        'email',
        'phone',
        'company',
        'visit_type',
        'purpose',
        'address',
        'to_see_user_id',
        'checked_in_by',
        'checked_out_by',
        'scheduled_time',
        'check_in_time',
        'check_out_time',
        'status',
        'visitor_tag_number',
        'live_image_path',
        'id_image_path',
        'notes',
        'duration_minutes',
        'meeting_start_time',
        'meeting_end_time',
        'waiting_time_minutes'
    ];

    protected $casts = [
        'scheduled_time' => 'datetime',
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'meeting_start_time' => 'datetime',
        'meeting_end_time' => 'datetime'
    ];

    // Relationships
    public function officeHolder()
    {
        return $this->belongsTo(User::class, 'to_see_user_id');
    }

    public function toSeeUser()
    {
        return $this->belongsTo(User::class, 'to_see_user_id');
    }

    public function checkedInBy()
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function checkedOutBy()
    {
        return $this->belongsTo(User::class, 'checked_out_by');
    }

    public function checkInBy()
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function checkOutBy()
    {
        return $this->belongsTo(User::class, 'checked_out_by');
    }

    public function logs()
    {
        return $this->hasMany(VisitorLog::class);
    }

    public function meetingNotes()
    {
        return $this->hasMany(MeetingNote::class);
    }

    // Helper Methods
    public function generateVisitorCode()
    {
        $date = date('Ymd');
        $random = strtoupper(substr(uniqid(), -6));
        return "VIS-{$date}-{$random}";
    }

    public function isWaiting()
    {
        return $this->status === 'waiting';
    }

    public function isInMeeting()
    {
        return $this->status === 'in_meeting';
    }

    public function isCheckedIn()
    {
        return $this->status === 'checked_in';
    }

    public function isCheckedOut()
    {
        return $this->status === 'checked_out';
    }

    public function isScheduled()
    {
        return $this->status === 'scheduled';
    }

    public function calculateWaitingTime()
    {
        if ($this->check_in_time && $this->meeting_start_time) {
            $checkIn = Carbon::parse($this->check_in_time);
            $meetingStart = Carbon::parse($this->meeting_start_time);
            
            // Use signed difference
            $minutes = $meetingStart->diffInMinutes($checkIn, false);
            
            // Return 0 if negative (data integrity issue)
            return max(0, $minutes);
        }
        return null;
    }

    public function calculateDuration()
    {
        if ($this->check_in_time && $this->check_out_time) {
            $checkIn = Carbon::parse($this->check_in_time);
            $checkOut = Carbon::parse($this->check_out_time);
            
            // Use signed difference
            $minutes = $checkOut->diffInMinutes($checkIn, false);
            
            // Return 0 if negative (data integrity issue)
            return max(0, $minutes);
        }
        return null;
    }

   public function calculateMeetingDuration()
    {
        if ($this->meeting_start_time && $this->meeting_end_time) {
            $start = Carbon::parse($this->meeting_start_time);
            $end = Carbon::parse($this->meeting_end_time);
            
            // Use signed difference
            $minutes = $end->diffInMinutes($start, false);
            
            // Return 0 if negative
            return max(0, $minutes);
        }
        return null;
    }
    
    public function getDurationAttribute()
    {
        if ($this->duration_minutes) {
            return $this->formatDuration($this->duration_minutes);
        }
        return 'N/A';
    }

    public function getWaitingTimeAttribute()
    {
        if ($this->waiting_time_minutes) {
            return $this->formatDuration($this->waiting_time_minutes);
        }
        return 'N/A';
    }

    /**
     * Get current waiting time (for visitors still waiting)
     */
    public function getCurrentWaitingTime()
    {
        if ($this->status === 'waiting' && $this->check_in_time) {
            $checkIn = Carbon::parse($this->check_in_time);
            $now = Carbon::now();
            $minutes = $now->diffInMinutes($checkIn);
            return $this->formatDuration($minutes);
        }
        
        // If meeting has started, return the calculated waiting time
        if ($this->waiting_time_minutes) {
            return $this->formatDuration($this->waiting_time_minutes);
        }
        
        return 'N/A';
    }

   /**
     * Get current meeting duration (for meetings in progress)
     */
    public function getCurrentMeetingDuration()
    {
        if ($this->status === 'in_meeting' && $this->meeting_start_time) {
            $start = Carbon::parse($this->meeting_start_time);
            $now = Carbon::now();
            $minutes = $now->diffInMinutes($start);
            return $this->formatDuration($minutes);
        }
        
        // If meeting has ended, return the calculated duration
        if ($this->meeting_start_time && $this->meeting_end_time) {
            return $this->getMeetingDurationAttribute();
        }
        
        return 'N/A';
    }

    /**
     * Get current visit duration (from check-in to now)
     */
    public function getCurrentDuration()
    {
        if ($this->check_in_time) {
            $checkIn = Carbon::parse($this->check_in_time);
            
            if ($this->check_out_time) {
                // Visitor has checked out
                if ($this->duration_minutes) {
                    return $this->formatDuration($this->duration_minutes);
                }
                $checkOut = Carbon::parse($this->check_out_time);
                $minutes = $checkOut->diffInMinutes($checkIn);
                return $this->formatDuration($minutes);
            } else {
                // Still in building - calculate current duration
                $now = Carbon::now();
                $minutes = $now->diffInMinutes($checkIn);
                return $this->formatDuration($minutes);
            }
        }
        
        return 'N/A';
    }

    public function getMeetingDurationAttribute()
    {
        if ($this->meeting_start_time && $this->meeting_end_time) {
            $duration = $this->calculateMeetingDuration();
            return $this->formatDuration($duration);
        }
        return 'N/A';
    }

    private function formatDuration($minutes)
    {
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        
        if ($hours > 0) {
            return "{$hours}h {$mins}m";
        }
        return "{$mins}m";
    }

    /**
     * Get waiting time minutes dynamically
    */
    public function getWaitingTimeMinutesAttribute()
    {
        // If stored value exists, use it
        if (isset($this->attributes['waiting_time_minutes'])) {
            return $this->attributes['waiting_time_minutes'];
        }
        
        // Calculate dynamically for waiting visitors
        if ($this->status === 'waiting' && $this->check_in_time) {
            $checkIn = Carbon::parse($this->check_in_time);
            return Carbon::now()->diffInMinutes($checkIn);
        }
        
        // Calculate if meeting has started
        if ($this->meeting_start_time && $this->check_in_time) {
            return $this->calculateWaitingTime();
        }
        
        return 0;
    }

    public function getFormattedCheckInTimeAttribute()
    {
        return $this->check_in_time ? $this->check_in_time->format('M d, Y h:i A') : 'Not checked in';
    }

    public function getFormattedCheckOutTimeAttribute()
    {
        return $this->check_out_time ? $this->check_out_time->format('M d, Y h:i A') : 'Not checked out';
    }

    public function getFormattedScheduledTimeAttribute()
    {
        return $this->scheduled_time ? $this->scheduled_time->format('M d, Y h:i A') : 'Not scheduled';
    }

    public function getVisitTypeBadgeAttribute()
    {
        $badges = [
            'official' => 'badge bg-primary', 
            'personal' => 'badge bg-info'
        ];
        
        $type = $this->visit_type ?? 'official';
        return '<span class="' . ($badges[$type] ?? 'badge bg-secondary') . '">' . ucfirst($type) . '</span>';
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'scheduled' => 'badge bg-info',
            'waiting' => 'badge bg-warning',
            'checked_in' => 'badge bg-primary',
            'in_meeting' => 'badge bg-success',
            'checked_out' => 'badge bg-secondary',
            'no_show' => 'badge bg-danger',
            'cancelled' => 'badge bg-dark'
        ];
        
        $status = $this->status ?? 'scheduled';
        $label = ucfirst(str_replace('_', ' ', $status));
        return '<span class="' . ($badges[$status] ?? 'badge bg-light text-dark') . '">' . $label . '</span>';
    }

    public function getLiveImageUrlAttribute()
    {
        if ($this->live_image_path) {
            // Check if file exists in public folder
            $imagePath = public_path($this->live_image_path);
            if (file_exists($imagePath)) {
                return asset($this->live_image_path);
            }
        }
        return null;
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeCheckedIn($query)
    {
        return $query->where('status', 'checked_in');
    }

    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting');
    }

    public function scopeInMeeting($query)
    {
        return $query->where('status', 'in_meeting');
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    public function scopeForOfficeHolder($query, $userId)
    {
        return $query->where('to_see_user_id', $userId);
    }

    public function scopeOfficialVisits($query)
    {
        return $query->where('visit_type', 'official');
    }

    public function scopePersonalVisits($query)
    {
        return $query->where('visit_type', 'personal');
    }

    public function scopeWithLongWaiting($query, $minutes = 30)
    {
        return $query->where('waiting_time_minutes', '>', $minutes)
                    ->whereIn('status', ['waiting', 'in_meeting']);
    }

    // Boot method - REMOVED automatic tag generation
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($visitor) {
            // Only generate visitor code if not provided
            if (empty($visitor->visitor_code)) {
                $visitor->visitor_code = $visitor->generateVisitorCode();
            }
            
            // DO NOT auto-generate tag number
            // Tag must be assigned manually through the form
        });

        static::updating(function ($visitor) {
            // Calculate waiting time when meeting starts
            if ($visitor->isDirty('meeting_start_time') && $visitor->meeting_start_time && $visitor->check_in_time) {
                $visitor->waiting_time_minutes = $visitor->calculateWaitingTime();
            }

            // Calculate duration when checked out
            if ($visitor->isDirty('check_out_time') && $visitor->check_in_time && $visitor->check_out_time) {
                $visitor->duration_minutes = $visitor->calculateDuration();
            }

            // Auto-update status based on times
            if ($visitor->isDirty('meeting_start_time') && $visitor->meeting_start_time) {
                $visitor->status = 'in_meeting';
            }
        });
    }
}