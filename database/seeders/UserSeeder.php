<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'first_name' => 'Admin',
            'last_name' => 'Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Host 1
        User::create([
            'first_name' => 'Animateur',
            'last_name' => 'Test1',
            'email' => 'host1@test.com',
            'password' => Hash::make('password123'),
            'role' => 'host',
        ]);

        // Host 2
        User::create([
            'first_name' => 'Animateur',
            'last_name' => 'Test2',
            'email' => 'host2@test.com',
            'password' => Hash::make('password123'),
            'role' => 'host',
        ]);

        // User 1
        User::create([
            'first_name' => 'Utilisateur',
            'last_name' => 'Test1',
            'email' => 'user1@test.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // User 2
        User::create([
            'first_name' => 'Utilisateur',
            'last_name' => 'Test2',
            'email' => 'user2@test.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }
}