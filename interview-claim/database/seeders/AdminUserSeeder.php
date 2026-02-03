<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@interview.com'],
            [
                'name' => 'Super Admin',
                'phone' => '9999999999',
                'password' => Hash::make('Admin@123'),

                // 🔑 IMPORTANT
                'role' => 'admin',
                'hr_status' => 'approved',
                'hr_approved_at' => now(),
            ]
        );
    }
}
