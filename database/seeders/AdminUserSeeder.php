<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'], // Check if this admin already exists
            [
                'name' => 'System Admin',
                'password' => Hash::make('admin123'), // Default password
                'role' => 'admin', // You must have "role" column in users table
            ]
        );
    }
}


