<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        if (!User::where('username', 'admin')->exists()) {
            User::create([
                'fullname' => 'Admin User',
                'username' => 'admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('admin123'), // hashed password
                'role' => 'admin',
                'status' => 'approved',
            ]);
        }

        // Example worker user
        if (!User::where('username', 'worker1')->exists()) {
            User::create([
                'fullname' => 'Worker One',
                'username' => 'worker1',
                'email' => 'worker1@example.com',
                'password' => Hash::make('worker123'),
                'role' => 'worker',
                'status' => 'approved',
            ]);
        }

        // Another example worker (pending)
        if (!User::where('username', 'worker2')->exists()) {
            User::create([
                'fullname' => 'Worker Two',
                'username' => 'worker2',
                'email' => 'worker2@example.com',
                'password' => Hash::make('worker123'),
                'role' => 'worker',
                'status' => 'pending',
            ]);
        }
    }
}
