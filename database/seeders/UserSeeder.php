<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'Rong-devforge@gmail.com'],
            [
                'name' => 'Rong',
                'password' => Hash::make('87654321'),
            ]
        );
    }
}
