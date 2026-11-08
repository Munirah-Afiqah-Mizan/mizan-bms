<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Client extends Authenticatable
{
    use Notifiable;

    protected $table = 'clients';
    protected $primaryKey = 'client_ID';

    protected $fillable = [
        'admin_ID',
        'client_name',
        'client_email',
        'client_password',
        'client_company_name',
        'client_register_num',
        'client_contact_person',
        'client_phone',
        'client_address',
        'client_financial_year_end',
        'profile_complete',
        'is_active',
    ];

    protected $hidden = [
        'client_password',
    ];

    public function getAuthPassword()
    {
        return $this->client_password;
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_ID', 'admin_ID');
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class, 'client_ID', 'client_ID');
    }
}