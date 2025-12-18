<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@teems.com',
            'password' => Hash::make('password'),
            'role' => 1, // Admin
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Manager User',
            'email' => 'manager@teems.com',
            'password' => Hash::make('password'),
            'role' => 2, // Manager
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Team Member',
            'email' => 'member@teems.com',
            'password' => Hash::make('password'),
            'role' => 3, // Team Member
            'status' => 'active',
        ]);
    }
}
