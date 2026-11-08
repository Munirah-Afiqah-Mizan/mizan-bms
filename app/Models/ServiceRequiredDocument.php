<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequiredDocument extends Model
{
    protected $table = 'service_required_documents';
    protected $primaryKey = 'required_doc_ID';

    protected $fillable = [
        'service_ID',
        'document_name',
        'document_description',
        'is_mandatory',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_ID', 'service_ID');
    }
}