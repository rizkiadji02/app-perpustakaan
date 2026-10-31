<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Str::random(40),
                'role' => 'petugas',
            ]
        );

        foreach ([
            ['name' => 'Petugas Perpustakaan 1', 'email' => 'petugas1@example.com'],
            ['name' => 'Petugas Perpustakaan 2', 'email' => 'petugas2@example.com'],
        ] as $petugas) {
            User::firstOrCreate(
                ['email' => $petugas['email']],
                [
                    'name' => $petugas['name'],
                    'password' => Str::random(40),
                    'role' => 'petugas',
                ]
            );
        }

        $this->call([
        UserSeeder::class,
    ]);
    }
}
