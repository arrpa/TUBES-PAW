<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class MuridSeeder extends Seeder
{
    /**
     * Jenjang tiap akun murid. Akun murid lain (mis. hasil registrasi)
     * otomatis diberi jenjang default "paud".
     */
    public function run(): void
    {
        $jenjang = [
            'murid' => 'paud',
            'murid_sd' => 'sd',
            'murid_smp' => 'smp',
        ];

        User::where('role', 'murid')->whereIn('username', array_keys($jenjang))->get()->each(function (User $user) use ($jenjang) {
            $user->murid()->updateOrCreate([], [
                'nama' => $user->name,
                'jenjang' => $jenjang[$user->username] ?? 'paud',
            ]);
        });
    }
}
