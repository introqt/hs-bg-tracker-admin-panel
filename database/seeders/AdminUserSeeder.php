<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'nikita.kolotilo@gmail.com'],
            [
                'name' => 'nikita',
                'password' => Hash::make('qweqwe33'),
            ]
        );
    }
}
