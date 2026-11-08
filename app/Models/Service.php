<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';
    protected $primaryKey = 'service_ID';

    protected $fillable = [
        'admin_ID',
        'service_name',
        'service_description',
        'involves_ssm',
        'involves_lhdn',
        'involves_epf',
        'involves_socso',
        'involves_hrdcorp',
        'involves_sst',
        'billing_cycle',
        'base_price',
        'is_active',
    ];

    protected $casts = [
        'involves_ssm'      => 'boolean',
        'involves_lhdn'     => 'boolean',
        'involves_epf'      => 'boolean',
        'involves_socso'    => 'boolean',
        'involves_hrdcorp'  => 'boolean',
        'involves_sst'      => 'boolean',
        'is_active'         => 'boolean',
    ];

    public function getComplexityAttribute(): string
    {
        $count = collect([
            $this->involves_ssm,
            $this->involves_lhdn,
            $this->involves_epf,
            $this->involves_socso,
            $this->involves_hrdcorp,
            $this->involves_sst,
        ])->filter()->count();

        if ($count === 0) return 'Low';
        if ($count === 1) return 'Medium';
        return 'High';
    }

    public function getAgenciesListAttribute(): string
    {
        $agencies = [];
        if ($this->involves_ssm)     $agencies[] = 'SSM';
        if ($this->involves_lhdn)    $agencies[] = 'LHDN';
        if ($this->involves_epf)     $agencies[] = 'KWSP/EPF';
        if ($this->involves_socso)   $agencies[] = 'PERKESO/SOCSO';
        if ($this->involves_hrdcorp) $agencies[] = 'HRD Corp';
        if ($this->involves_sst)     $agencies[] = 'SST/Kastam';
        return empty($agencies) ? 'None' : implode(', ', $agencies);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_ID', 'admin_ID');
    }

    public function requiredDocuments()
    {
        return $this->hasMany(ServiceRequiredDocument::class, 'service_ID', 'service_ID');
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class, 'service_ID', 'service_ID');
    }
}