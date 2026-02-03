<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Student User',
                'email' => 'student@example.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],
            [
                'name' => 'Staff User',
                'email' => 'staff@example.com',
                'password' => Hash::make('password'),
                'role' => 'staff',
            ],
            [
                'name' => 'HOD User',
                'email' => 'hod@example.com',
                'password' => Hash::make('password'),
                'role' => 'hod',
            ],
            [
                'name' => 'Warden User',
                'email' => 'warden@example.com',
                'password' => Hash::make('password'),
                'role' => 'warden',
            ],
            [
                'name' => 'Security User',
                'email' => 'security@example.com',
                'password' => Hash::make('password'),
                'role' => 'security',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
