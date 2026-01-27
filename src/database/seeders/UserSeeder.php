<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->count(5)->create();

        User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name'     => '一般 太郎',
                'password' => Hash::make('password'),
            ]
        );
    }
}
