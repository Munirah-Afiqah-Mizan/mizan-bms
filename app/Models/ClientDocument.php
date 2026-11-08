<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientDocument extends Model {
    protected $table = 'client_documents';
    protected $primaryKey = 'document_ID';

    protected $fillable = [
        'request_ID', 'required_doc_ID', 'file_name', 'file_path',
        'file_type', 'file_size', 'status', 'admin_remarks', 'uploaded_at',
    ];

    protected $casts = ['uploaded_at' => 'datetime'];

    public function serviceRequest(): BelongsTo {
        return $this->belongsTo(ServiceRequest::class, 'request_ID', 'request_ID');
    }
    public function requiredDocument(): BelongsTo {
        return $this->belongsTo(ServiceRequiredDocument::class, 'required_doc_ID', 'required_doc_ID');
    }
    public function getFileSizeFormattedAttribute(): string {
        if (!$this->file_size) return '—';
        $b = $this->file_size;
        if ($b < 1024) return $b . ' B';
        if ($b < 1048576) return round($b / 1024, 1) . ' KB';
        return round($b / 1048576, 1) . ' MB';
    }
}