<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class StaffUsersSeeder extends Seeder
{
    /**
     * Seed admin, dokter, dan perawat default.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'admin@demo.com',
                'password' => 'passwordadmin',
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Andi Pratama',
                'email' => 'dokter@demo.com',
                'password' => 'passworddokter',
                'role' => 'dokter',
                'is_active' => true,
            ],
            [
                'name' => 'Drg. Budi Santoso',
                'email' => 'dokter2@demo.com',
                'password' => 'passworddokter',
                'role' => 'dokter',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Citra Kirana, Sp.A',
                'email' => 'dokter3@demo.com',
                'password' => 'passworddokter',
                'role' => 'dokter',
                'is_active' => true,
            ],
            [
                'name' => 'Perawat Demo',
                'email' => 'perawat@demo.com',
                'password' => 'passwordperawat',
                'role' => 'perawat',
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
