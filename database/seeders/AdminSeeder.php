<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('123456'),
            'role' => 'admin'
        ]);

        // Customer Ivan
        User::create([
            'name' => 'Ivan',
            'email' => 'ivan@email.com',
            'password' => Hash::make('123456'),
            'role' => 'customer'
        ]);
    }
}
