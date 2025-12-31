<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Couple',
            'email' => 'admin@menara.com',
            'password' => Hash::make('menara2611'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }
}
