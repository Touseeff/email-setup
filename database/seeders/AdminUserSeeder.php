<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@coldemail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin@12345'),
                'status' => 'active',
            ]
        );
    }
}
