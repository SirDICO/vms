<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MeetingNote extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'visitor_id',
        'office_holder_id',
        'notes',
        'meeting_type',
        'importance',
        'follow_up_action',
        'follow_up_date',
        'requires_follow_up',
        'meeting_outcome',
        'decision_taken',
        'action_items',
        'attachments',
        'is_confidential'
    ];

    protected $casts = [
        'follow_up_date' => 'datetime',
        'requires_follow_up' => 'boolean',
        'is_confidential' => 'boolean',
        'action_items' => 'array',
        'attachments' => 'array'
    ];

    // Relationships
    public function visitor()
    {
        return $this->belongsTo(Visitor::class);
    }

    public function officeHolder()
    {
        return $this->belongsTo(User::class, 'office_holder_id');
    }

    // Helper Methods
    public function getFormattedNotesAttribute()
    {
        return nl2br(e($this->notes));
    }

    public function getShortNotesAttribute()
    {
        return strlen($this->notes) > 100 
            ? substr($this->notes, 0, 100) . '...' 
            : $this->notes;
    }

    public function isFollowUpRequired()
    {
        return $this->requires_follow_up && $this->follow_up_date;
    }

    public function getMeetingTypeIconAttribute()
    {
        $icons = [
            'in_person' => 'fas fa-user',
            'phone' => 'fas fa-phone',
            'virtual' => 'fas fa-video'
        ];
        
        return $icons[$this->meeting_type] ?? 'fas fa-meeting';
    }

    public function getMeetingTypeTextAttribute()
    {
        $types = [
            'in_person' => 'In Person',
            'phone' => 'Phone Call',
            'virtual' => 'Virtual Meeting'
        ];
        
        return $types[$this->meeting_type] ?? 'Meeting';
    }

    public function getImportanceBadgeAttribute()
    {
        $badges = [
            'low' => 'badge badge-info',
            'medium' => 'badge badge-primary',
            'high' => 'badge badge-warning',
            'critical' => 'badge badge-danger'
        ];
        
        $importance = $this->importance ?? 'medium';
        return '<span class="' . ($badges[$importance] ?? 'badge badge-secondary') . '">' . ucfirst($importance) . '</span>';
    }

    public function getOutcomeBadgeAttribute()
    {
        if (!$this->meeting_outcome) return '';
        
        $badges = [
            'successful' => 'badge badge-success',
            'needs_follow_up' => 'badge badge-warning',
            'unsuccessful' => 'badge badge-danger',
            'rescheduled' => 'badge badge-info',
            'partial_success' => 'badge badge-primary'
        ];
        
        $outcome = $this->meeting_outcome;
        $label = ucfirst(str_replace('_', ' ', $outcome));
        return '<span class="' . ($badges[$outcome] ?? 'badge badge-secondary') . '">' . $label . '</span>';
    }

    public function getFollowUpStatusAttribute()
    {
        if (!$this->follow_up_date) return null;
        
        $now = now();
        $followUp = $this->follow_up_date;
        
        if ($followUp < $now) {
            return 'overdue';
        } elseif ($followUp->diffInHours($now) <= 24) {
            return 'due_soon';
        } else {
            return 'scheduled';
        }
    }

    public function getActionItemsArrayAttribute()
    {
        return $this->action_items ?? [];
    }

    public function getAttachmentsArrayAttribute()
    {
        return $this->attachments ?? [];
    }

    public function addActionItem($item, $assignedTo = null, $dueDate = null)
    {
        $actionItems = $this->action_items ?? [];
        $actionItems[] = [
            'item' => $item,
            'assigned_to' => $assignedTo,
            'due_date' => $dueDate,
            'completed' => false,
            'created_at' => now()
        ];
        
        $this->action_items = $actionItems;
        $this->save();
    }
}