<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'role' => 2,
            'password' => Hash::make('admin'),
        ]);
        User::firstOrCreate([
            'email' => 'accountant@example.com',
        ], [
            'name' => 'accountant',
            'role' => 4,
            'password' => Hash::make('accountant'),
        ]);

    }
}
