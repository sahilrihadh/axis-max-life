<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@axis.com'], // check existing
            [
                'name' => 'admin',
                'password' => Hash::make('axis@321'),
            ]
        );
    }
}
