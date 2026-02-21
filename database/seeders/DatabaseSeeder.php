<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        DB::table('users')->insert(
            [
                'name' => 'mamat',
                'email' => 'mamat@example.com',
                'username' => 'mamat',
                'password' => Hash::make('mamat123'),
                'role' => 'peminjam',
            ],
        );

        DB::table('users')->insert(
            [
                'name' => 'farel',
                'email' => 'farel@example.com',
                'username' => 'farel',
                'password' => Hash::make('farel123'),
                'role' => 'admin',
            ]);

        DB::table('users')->insert(
            [
                'name' => 'sami',
                'email' => 'sami@example.com',
                'username' => 'sami',
                'password' => Hash::make('sami123'),
                'role' => 'petugas',
            ]);
    }
}
