<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Satu akun demo untuk tiap peran.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Pemilik Bimbel',
                'username' => 'pemilik',
                'email' => 'pemilik@bimbelhaliza.test',
                'password' => 'pemilik123',
                'role' => 'pemilik',
            ],
            [
                'name' => 'Guru Bimbel',
                'username' => 'guru',
                'email' => 'guru@bimbelhaliza.test',
                'password' => 'guru123',
                'role' => 'guru',
            ],
            [
                'name' => 'Murid Bimbel',
                'username' => 'murid',
                'email' => 'murid@bimbelhaliza.test',
                'password' => 'murid123',
                'role' => 'murid',
            ],
            [
                'name' => 'Murid SD',
                'username' => 'murid_sd',
                'email' => 'muridsd@bimbelhaliza.test',
                'password' => 'muridsd123',
                'role' => 'murid',
            ],
            [
                'name' => 'Murid SMP',
                'username' => 'murid_smp',
                'email' => 'muridsmp@bimbelhaliza.test',
                'password' => 'muridsmp123',
                'role' => 'murid',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['username' => $user['username']], $user);
        }
    }
}
