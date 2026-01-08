<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin ShipTrak',
            'email' => 'admin@shiptrak.com',
            'password' => Hash::make('admin123'),
        ]);
    }
}
