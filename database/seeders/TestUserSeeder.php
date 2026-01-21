<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'ziegenbalgbenjamin2004@gmail.com'],
            [
                'name' => 'Ziegen Benjamin',
                'password' => Hash::make('password'),
            ]
        );
    }
}
