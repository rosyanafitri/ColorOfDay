<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@colorofday.com'],
            [
                'name' => 'Administrator',
                'email' => 'admin@colorofday.com',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );
    }
}
