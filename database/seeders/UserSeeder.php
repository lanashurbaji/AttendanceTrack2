<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'manager'],
            [
                'name' => 'Manager',
                'email' => 'manager@example.com',
                'password' => 'Manager@123',
                'role' => 'manager',
            ]
        );

        User::updateOrCreate(
            ['username' => 'employee'],
            [
                'name' => 'Employee',
                'email' => 'employee@example.com',
                'password' => 'Employee@123',
                'role' => 'employee',
            ]
        );
    }
}
