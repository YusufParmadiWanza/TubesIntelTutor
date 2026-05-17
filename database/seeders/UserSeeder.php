<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@itstutor.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Create Student
        User::create([
            'name'     => 'Budi Student',
            'email'    => 'student@itstutor.com',
            'password' => Hash::make('password'),
            'role'     => 'student',
        ]);
    }
}
