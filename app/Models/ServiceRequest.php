<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ServiceRequest extends Model
{
    protected $table = 'service_requests';
    protected $primaryKey = 'request_ID';

    protected $fillable = [
        'client_ID',
        'service_ID',
        'status',
        'request_date',
        'notes',
    ];

    protected $casts = [
        'request_date' => 'date'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_ID', 'client_ID');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_ID', 'service_ID');
    }

     public function documents(): HasMany {
        return $this->hasMany(ClientDocument::class, 'request_ID', 'request_ID');
    }

    public function deadline(): HasOne {
        return $this->hasOne(ServiceDeadline::class, 'request_ID', 'request_ID');
    }

    // Used as fuzzy logic input
    public function getDocumentCompletenessAttribute(): float {
        $required = $this->service->requiredDocuments()->count();
        if ($required === 0) return 100.0;
        $approved = $this->documents()->where('status', 'Approved')->count();
        return round(($approved / $required) * 100, 2);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class, 'request_ID', 'request_ID');
    }
}