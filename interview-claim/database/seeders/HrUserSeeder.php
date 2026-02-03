<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class HrUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'hr@interview.com'],
            [
                'name' => 'HR User',
                'phone' => '8888888888',
                'password' => Hash::make('Hr@12345'),
                'role' => 'hr',
            ]
        );
    }
}
