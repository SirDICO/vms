<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'visitor_id',
        'user_id',
        'action',
        'old_status',
        'new_status',
        'details',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'details' => 'array'
    ];

    // Relationships
    public function visitor()
    {
        return $this->belongsTo(Visitor::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper Methods
    public function getFormattedDetailsAttribute()
    {
        $details = $this->details ?? [];
        
        switch ($this->action) {
            case 'check_in':
                return "Checked in at " . ($details['time'] ?? 'N/A') . " by " . ($this->user->name ?? 'System');
            case 'check_out':
                return "Checked out at " . ($details['time'] ?? 'N/A') . " by " . ($this->user->name ?? 'System');
            case 'meeting_started':
                return "Meeting started at " . ($details['time'] ?? 'N/A');
            case 'meeting_ended':
                return "Meeting ended at " . ($details['time'] ?? 'N/A');
            case 'visitor_waiting':
                return "Visitor marked as waiting";
            case 'status_changed':
                $from = ucfirst(str_replace('_', ' ', $this->old_status ?? 'N/A'));
                $to = ucfirst(str_replace('_', ' ', $this->new_status ?? 'N/A'));
                return "Status changed from {$from} to {$to}";
            case 'rescheduled':
                $from = $details['from'] ?? 'N/A';
                $to = $details['to'] ?? 'N/A';
                return "Rescheduled from {$from} to {$to}";
            case 'note_added':
                return "Added note: " . substr($details['note'] ?? '', 0, 50) . '...';
            case 'tag_issued':
                return "Issued tag: " . ($details['tag_number'] ?? 'N/A');
            default:
                return ucfirst(str_replace('_', ' ', $this->action));
        }
    }

    public function getFormattedTimeAttribute()
    {
        return $this->created_at->format('M d, Y h:i A');
    }

    public function getActionIconAttribute()
    {
        $icons = [
            'check_in' => 'fas fa-sign-in-alt text-primary',
            'check_out' => 'fas fa-sign-out-alt text-success',
            'meeting_started' => 'fas fa-handshake text-info',
            'meeting_ended' => 'fas fa-handshake text-secondary',
            'visitor_waiting' => 'fas fa-clock text-warning',
            'status_changed' => 'fas fa-exchange-alt text-info',
            'rescheduled' => 'fas fa-calendar-alt text-warning',
            'note_added' => 'fas fa-sticky-note text-success',
            'created' => 'fas fa-plus-circle text-primary',
            'cancelled' => 'fas fa-times-circle text-danger',
            'tag_issued' => 'fas fa-tag text-info',
            'id_verified' => 'fas fa-id-card text-success',
            'photo_captured' => 'fas fa-camera text-primary'
        ];
        
        return $icons[$this->action] ?? 'fas fa-circle text-secondary';
    }
}