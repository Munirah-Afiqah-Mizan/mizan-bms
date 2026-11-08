<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $table = 'invoices';
    protected $primaryKey = 'invoice_ID';

    protected $fillable = [
        'request_ID',
        'invoice_number',
        'base_amount',
        'addon_amount',
        'total_amount',
        'addon_description',
        'status',
        'invoice_date',
        'due_date',
        'notes',
        'payment_evidence',
        'payment_evidence_name',
        'evidence_uploaded_at',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date'     => 'date',
        'base_amount'  => 'float',
        'addon_amount' => 'float',
        'total_amount' => 'float',
        'evidence_uploaded_at' => 'datetime',
    ];

    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class, 'request_ID', 'request_ID');
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'Paid'   => 'success',
            'Unpaid' => 'danger',
            default  => 'secondary',
        };
    }

    // Auto-generate invoice number: INV-2024-0001
    public static function generateNumber(): string
    {
        $year  = now()->format('Y');
        $last  = self::whereYear('created_at', $year)->max('invoice_ID') ?? 0;
        $count = $last + 1;
        return 'INV-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}