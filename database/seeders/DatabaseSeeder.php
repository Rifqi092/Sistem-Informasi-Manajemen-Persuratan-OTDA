<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Rifqi',
            'username' => 'Rifqi101',
            'email' => 'rifqifaisal@gmail.com',
            'password' => Hash::make('password'),
            'level' => 0
        ]);
        User::create([
            'name' => 'Budi Irawan',
            'username' => 'Budisetya11',
            'email' => 'Budisetya11@gmail.com',
            'password' => Hash::make('password'),
            'level' => 1
        ]);
    }
}
