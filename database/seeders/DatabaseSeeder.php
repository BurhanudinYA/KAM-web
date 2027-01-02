<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@kam.test'],
            [
                'nama' => 'Admin KAM',
                'username' => 'adminkam',
                'password' => 'password123',
                'role' => 'admin',
                'noHP' => '081200000000',
            ]
        );

        User::firstOrCreate(
            ['email' => 'calon@kam.test'],
            [
                'nama' => 'Calon Penyewa',
                'username' => 'calonkam',
                'password' => 'password123',
                'role' => 'calon_penyewa',
                'noHP' => '081200000001',
            ]
        );
    }
}
