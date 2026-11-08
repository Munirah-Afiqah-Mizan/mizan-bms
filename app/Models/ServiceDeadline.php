<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceDeadline extends Model {
    protected $table = 'service_deadlines';
    protected $primaryKey = 'deadline_ID';

    protected $fillable = ['request_ID', 'deadline_date', 'notes'];
    protected $casts = [
        'deadline_date' => 'date',
        'calculated_at'  => 'datetime',
        'risk_score'     => 'float',
        ];

    public function serviceRequest(): BelongsTo {
        return $this->belongsTo(ServiceRequest::class, 'request_ID', 'request_ID');
    }
    public function getDaysRemainingAttribute(): int {
        return (int) now()->startOfDay()->diffInDays($this->deadline_date->startOfDay(), false);
    }
    public function getUrgencyLabelAttribute(): string {
        $d = $this->days_remaining;
        if ($d < 0)  return 'Overdue';
        if ($d <= 3) return 'Critical';
        if ($d <= 7) return 'Warning';
        return 'On Track';
    }
    public function getUrgencyColorAttribute(): string {
        return match($this->urgency_label) {
            'Overdue'  => 'danger',
            'Critical' => 'warning',
            'Warning'  => 'info',
            default    => 'success',
        };
    }
    public function getRiskColorAttribute(): string
    {
        return match($this->risk_level) {
            'High'   => 'danger',
            'Medium' => 'warning',
            'Low'    => 'success',
            default  => 'secondary',
        };
    }
    
}