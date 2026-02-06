<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Tag extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tag_number',
        'status',
        'color',
        'current_visitor_id',
        'last_visitor_id',
        'last_issued_at',
        'last_returned_at',
        'usage_count',
        'notes',
        'is_active',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'last_issued_at' => 'datetime',
        'last_returned_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function currentVisitor()
    {
        return $this->belongsTo(Visitor::class, 'current_visitor_id');
    }

    public function lastVisitor()
    {
        return $this->belongsTo(Visitor::class, 'last_visitor_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function logs()
    {
        return $this->hasMany(TagLog::class);
    }

    // Helper Methods
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'available' => 'badge bg-success',
            'issued' => 'badge bg-primary',
            'lost' => 'badge bg-danger',
            'damaged' => 'badge bg-warning',
            'retired' => 'badge bg-secondary'
        ];
        
        return '<span class="' . ($badges[$this->status] ?? 'badge bg-light text-dark') . '">' . 
               ucfirst($this->status) . 
               '</span>';
    }

    public function getColorBadgeAttribute()
    {
        if (!$this->color) return '<span class="badge bg-light text-dark">No color</span>';
        
        $colors = [
            'red' => 'danger',
            'blue' => 'primary',
            'green' => 'success',
            'yellow' => 'warning',
            'purple' => 'info',
            'orange' => 'warning',
            'pink' => 'info',
            'black' => 'dark',
            'white' => 'light'
        ];
        
        $badgeClass = $colors[$this->color] ?? 'secondary';
        return '<span class="badge bg-' . $badgeClass . '">' . ucfirst($this->color) . '</span>';
    }

    public function getDaysSinceLastUseAttribute()
    {
        if (!$this->last_issued_at) {
            return 'Never used';
        }
        
        $lastUsed = Carbon::parse($this->last_issued_at);
        return $lastUsed->diffInDays(Carbon::now()) . ' days ago';
    }

    public function getFormattedLastIssuedAttribute()
    {
        return $this->last_issued_at ? $this->last_issued_at->format('M d, Y h:i A') : 'Never issued';
    }

    public function getFormattedLastReturnedAttribute()
    {
        return $this->last_returned_at ? $this->last_returned_at->format('M d, Y h:i A') : 'Never returned';
    }

    public function markAsIssued($visitorId)
    {
        $this->update([
            'status' => 'issued',
            'current_visitor_id' => $visitorId,
            'last_visitor_id' => $visitorId,
            'last_issued_at' => now(),
            'usage_count' => $this->usage_count + 1
        ]);
    }

    public function markAsReturned()
    {
        $this->update([
            'status' => 'available',
            'current_visitor_id' => null,
            'last_returned_at' => now()
        ]);
    }

    public function markAsLost()
    {
        $this->update([
            'status' => 'lost',
            'current_visitor_id' => null,
            'last_returned_at' => now()
        ]);
    }

    public function markAsDamaged()
    {
        $this->update([
            'status' => 'damaged',
            'current_visitor_id' => null,
            'last_returned_at' => now()
        ]);
    }

    public function markAsRetired()
    {
        $this->update([
            'status' => 'retired',
            'current_visitor_id' => null,
            'is_active' => false
        ]);
    }

    public function isAvailable()
    {
        return $this->status === 'available' && $this->is_active;
    }

    public function isIssued()
    {
        return $this->status === 'issued';
    }

    public function isLost()
    {
        return $this->status === 'lost';
    }

    public function isDamaged()
    {
        return $this->status === 'damaged';
    }

    public function isRetired()
    {
        return $this->status === 'retired';
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available')->where('is_active', true);
    }

    public function scopeIssued($query)
    {
        return $query->where('status', 'issued');
    }

    public function scopeLost($query)
    {
        return $query->where('status', 'lost');
    }

    public function scopeDamaged($query)
    {
        return $query->where('status', 'damaged');
    }

    public function scopeRetired($query)
    {
        return $query->where('status', 'retired');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeByColor($query, $color)
    {
        return $query->where('color', $color);
    }

    public function scopeRecentlyUsed($query, $days = 7)
    {
        return $query->where('last_issued_at', '>=', Carbon::now()->subDays($days));
    }

    public function scopeRarelyUsed($query, $days = 30)
    {
        return $query->where('last_issued_at', '<=', Carbon::now()->subDays($days))
                     ->orWhereNull('last_issued_at');
    }

    // Boot method
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($tag) {
            if (auth()->check()) {
                $tag->created_by = auth()->id();
            }
        });

        static::updating(function ($tag) {
            if (auth()->check()) {
                $tag->updated_by = auth()->id();
            }
        });

        static::created(function ($tag) {
            // Create initial log
            TagLog::create([
                'tag_id' => $tag->id,
                'user_id' => auth()->id() ?? null,  // Added user_id
                'action' => 'created',
                'details' => ['tag_number' => $tag->tag_number],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
        });
    }
}