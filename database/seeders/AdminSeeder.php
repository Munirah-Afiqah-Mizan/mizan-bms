<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'admin_name'     => 'Mizan Admin',
            'admin_email'    => 'admin@mizan.com',
            'admin_password' => Hash::make('admin1234'),
            'is_active'      => true,
        ]);
    }
}
