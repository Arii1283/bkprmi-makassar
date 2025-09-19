<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator LPPTKA',
            'email' => 'admin@lpptka.id',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);
    }
} 