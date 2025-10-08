<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the users table.
     *
     * @return void
     */
    public function run(): void
    {
        User::create([
            'name' => 'User1',
            'mobile' => '09123456789',
            'email' => 'user1@example.com',
            'password' => Hash::make('123456'),
        ]);
    }
}
