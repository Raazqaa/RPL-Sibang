<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'nurjaman'],
            [
                'name' => 'Muhamad Nurjaman',
                'email' => 'muhamadnurjaman@gmail.com',
                'password' => 'password123',
                'role' => 'owner',
            ]
        );

        User::updateOrCreate(
            ['username' => 'karyawan1'],
            [
                'name' => 'Staf Toko',
                'email' => 'karyawan1@sibang.local',
                'password' => 'password123',
                'role' => 'karyawan',
            ]
        );
    }
}