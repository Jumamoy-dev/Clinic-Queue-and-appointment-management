<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@gmail.com',
        ], [
            'name' => 'Admin User',
            'password' => Hash::make('123123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::updateOrCreate([
            'email' => 'user@gmail.com',
        ], [
            'name' => 'John User',
            'password' => Hash::make('123123'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);
    }
}
