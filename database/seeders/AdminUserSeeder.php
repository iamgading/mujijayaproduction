<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mujijaya.com'],
            [
                'username' => 'mujijaya',
                'name' => 'Muji Jaya Admin',
                'password' => Hash::make('kudus2026'),
                'role' => 'admin',
            ]
        );
    }
}
