<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin RPX',
                'username' => 'admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ],
            [
                'name' => 'Petugas Warehouse',
                'username' => 'petugas',
                'password' => Hash::make('password123'),
                'role' => 'petugas_warehouse',
            ],
            [
                'name' => 'Supervisor RPX',
                'username' => 'supervisor',
                'password' => Hash::make('password123'),
                'role' => 'supervisor',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['username' => $user['username']],
                $user
            );
        }

        $this->call(BarangSeeder::class);
    }
}
