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
            ['email' => 'rong-dev@gmail.com'],
            [
                'name' => 'Rong',
                'password' => Hash::make('12345678'),
            ]
        );
    }
}
