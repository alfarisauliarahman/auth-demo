<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@gmail.com',
                'password' => Hash::make('password'),
                'no_hp'    => '08123456789',
                'role'     => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'alfaris@gmail.com'],
            [
                'name'     => 'Alfaris',
                'email'    => 'alfaris@gmail.com',
                'password' => Hash::make('password'),
                'no_hp'    => '08987654321',
                'role'     => 'user',
            ]
        );
    }
}
