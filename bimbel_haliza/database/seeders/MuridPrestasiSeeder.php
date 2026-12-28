<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MuridPrestasiSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('Akun contoh hanya tersedia di lingkungan local atau testing.');

            return;
        }

        $kelas = [
            'paud' => ['Alya Putri', 'Bima Aditya', 'Citra Lestari'],
            'sd' => ['Dimas Pratama', 'Elisa Zahra', 'Farhan Akbar'],
            'smp' => ['Gita Maharani', 'Hanif Fadli', 'Intan Kirana'],
        ];
        $guruId = User::where('role', 'guru')->value('id');

        DB::transaction(function () use ($kelas, $guruId) {
            foreach ($kelas as $jenjang => $names) {
                $subjects = $jenjang === 'paud'
                    ? ['Mengenal angka', 'Mengenal huruf', 'Mengenal warna']
                    : ['Matematika', 'Bahasa Indonesia', 'IPA'];

                foreach ($names as $index => $name) {
                    $username = $jenjang.'_'.($index + 1);
                    $email = $username.'@bimbelhaliza.test';
                    if (User::where('username', $username)->orWhere('email', $email)->exists()) {
                        continue;
                    }

                    $user = User::create([
                        'name' => $name, 'username' => $username, 'email' => $email,
                        'password' => 'HalizaDemo2026!', 'role' => 'murid',
                        'status_pembayaran' => 'lunas',
                    ]);
                    $murid = $user->murid()->create(['nama' => $name, 'jenjang' => $jenjang]);
                    foreach ($subjects as $i => $subject) {
                        $murid->nilai()->create([
                            'guru_id' => $guruId, 'mata_pelajaran' => $subject,
                            'kategori' => 'tugas', 'skor' => 88 + 3 * $index + 2 * $i,
                            'tanggal_penilaian' => today()->subDays(2 - $i),
                        ]);
                    }
                }
            }
        });
    }
}
