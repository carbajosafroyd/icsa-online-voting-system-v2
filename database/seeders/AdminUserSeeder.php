<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Use a realistic email for the institution
        User::create([
            'name' => 'ICSA System Admin',
            'email' => 'admin@dnsc.edu.ph',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }
}
