<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Creates a demo super admin for local development.
     * Login: admin@example.com / password (change it outside local use).
     */
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Demo Admin',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'phone_number' => '01000000000',
                'super_admin' => true,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
    }
}
