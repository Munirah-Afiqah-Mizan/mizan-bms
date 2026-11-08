<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admins';
    protected $primaryKey = 'admin_ID';

    protected $fillable = [
        'admin_name',
        'admin_email',
        'admin_password',
        'is_active',
    ];

    protected $hidden = [
        'admin_password',
    ];

    public function getAuthPassword()
    {
        return $this->admin_password;
    }

    public function clients()
    {
        return $this->hasMany(Client::class, 'admin_ID', 'admin_ID');
    }
}