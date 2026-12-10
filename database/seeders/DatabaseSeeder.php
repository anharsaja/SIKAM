<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'fullname' => 'Administrator SIKAM',
                'email' => 'admin@sikam.local',
                'password' => 'admin',
                'address' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['username' => 'user'],
            [
                'fullname' => 'Pengguna SIKAM',
                'email' => 'user@sikam.local',
                'password' => 'user',
                'address' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                'role' => 'user',
            ]
        );
    }
}
