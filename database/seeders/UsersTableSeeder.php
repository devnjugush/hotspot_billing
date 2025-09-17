<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@hotspot.test',
            'phone' => '0700000000',
            'role' => 'admin',
            'is_active' => true,
            'password' => Hash::make('password'), // 🔑 Default password
        ]);

        // Optionally, a test user
        User::create([
            'name' => 'Test User',
            'email' => 'user@hotspot.test',
            'phone' => '0711111111',
            'role' => 'user',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);
    }
}
