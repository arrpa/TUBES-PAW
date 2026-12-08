<?php

namespace Database\Seeders;

use App\Models\RoleToken;
use Illuminate\Database\Seeder;

class RoleTokenSeeder extends Seeder
{
    /**
     * Token registrasi untuk tiap peran.
     */
    public function run(): void
    {
        $tokens = [
            'pemilik' => 'PEMILIK-2026',
            'guru' => 'GURU-2026',
            'murid' => 'MURID-2026',
        ];

        foreach ($tokens as $role => $token) {
            RoleToken::updateOrCreate(['role' => $role], ['token' => $token]);
        }
    }
}
