<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Jalankan database seeder.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Psikolog',
            'email' => 'admin@psikolog.test',
            'password' => Hash::make('123456'), // password default
        ]);
    }
}
