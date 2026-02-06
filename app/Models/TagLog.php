<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TagLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'tag_id',
        'user_id',
        'action',
        'details',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'details' => 'array'
    ];

    // Relationships
    public function tag()
    {
        return $this->belongsTo(Tag::class);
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
            case 'created':
                $tagNumber = $details['tag_number'] ?? 'N/A';
                return "Tag {$tagNumber} was created";
            case 'issued':
                $visitorCode = $details['visitor_code'] ?? 'N/A';
                $visitorName = $details['visitor_name'] ?? 'Unknown';
                return "Tag issued to {$visitorName} ({$visitorCode})";
            case 'returned':
                $visitorCode = $details['previous_visitor_code'] ?? $details['visitor_code'] ?? 'N/A';
                $condition = $details['condition'] ?? 'unknown condition';
                return "Tag returned from visitor {$visitorCode} in {$condition} condition";
            case 'status_changed':
                $from = ucfirst($details['from'] ?? 'N/A');
                $to = ucfirst($details['to'] ?? 'N/A');
                $reason = $details['reason'] ?? '';
                return "Status changed from {$from} to {$to}" . ($reason ? ". Reason: {$reason}" : '');
            case 'lost':
                $reason = $details['reason'] ?? 'Not specified';
                return "Tag marked as lost. Reason: {$reason}";
            case 'damaged':
                $reason = $details['reason'] ?? 'Not specified';
                return "Tag marked as damaged. Reason: {$reason}";
            case 'retired':
                $reason = $details['reason'] ?? 'Not specified';
                return "Tag marked as retired. Reason: {$reason}";
            case 'repaired':
                return "Tag repaired and made available again";
            case 'found':
                return "Lost tag found and made available again";
            case 'updated':
                $changes = [];
                if (isset($details['old']) && isset($details['new'])) {
                    $old = $details['old'];
                    $new = $details['new'];
                    
                    if (($old['color'] ?? null) !== ($new['color'] ?? null)) {
                        $changes[] = "color changed to " . ($new['color'] ?? 'none');
                    }
                    if (($old['is_active'] ?? null) !== ($new['is_active'] ?? null)) {
                        $changes[] = ($new['is_active'] ? 'activated' : 'deactivated');
                    }
                    if (($old['notes'] ?? null) !== ($new['notes'] ?? null)) {
                        $changes[] = "notes updated";
                    }
                }
                return "Tag updated: " . (count($changes) > 0 ? implode(', ', $changes) : 'information modified');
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
            'created' => 'fas fa-plus-circle text-primary',
            'issued' => 'fas fa-user-check text-success',
            'returned' => 'fas fa-undo text-info',
            'status_changed' => 'fas fa-exchange-alt text-warning',
            'lost' => 'fas fa-search text-danger',
            'damaged' => 'fas fa-exclamation-triangle text-danger',
            'retired' => 'fas fa-trash-alt text-secondary',
            'repaired' => 'fas fa-tools text-success',
            'found' => 'fas fa-search-location text-success',
            'updated' => 'fas fa-edit text-info'
        ];
        
        return $icons[$this->action] ?? 'fas fa-circle text-secondary';
    }
}