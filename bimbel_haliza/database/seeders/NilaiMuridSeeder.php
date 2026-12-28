<?php

namespace Database\Seeders;

use App\Models\Murid;
use App\Models\NilaiMurid;
use App\Models\User;
use Illuminate\Database\Seeder;

class NilaiMuridSeeder extends Seeder
{
    /**
     * Tambahkan data rapor demo tanpa menggandakan nilai saat seeder diulang.
     */
    public function run(): void
    {
        $guru = User::where('role', 'guru')->firstOrFail();
        $contohNilai = [
            [
                ['mata_pelajaran' => 'Matematika', 'kategori' => 'tugas', 'skor' => 92, 'tanggal_penilaian' => '2026-12-01', 'catatan' => 'Teliti dan memahami konsep dengan baik.'],
                ['mata_pelajaran' => 'Bahasa Indonesia', 'kategori' => 'quiz', 'skor' => 86, 'tanggal_penilaian' => '2026-12-03', 'catatan' => 'Pemahaman bacaan sangat baik.'],
                ['mata_pelajaran' => 'IPA', 'kategori' => 'ujian', 'skor' => 89, 'tanggal_penilaian' => '2026-12-05', 'catatan' => 'Terus pertahankan konsistensi belajar.'],
                ['mata_pelajaran' => 'Tryout Umum', 'kategori' => 'tryout', 'skor' => 90, 'tanggal_penilaian' => '2026-12-07', 'catatan' => 'Hasil tryout sangat memuaskan.'],
            ],
            [
                ['mata_pelajaran' => 'Matematika', 'kategori' => 'tugas', 'skor' => 78, 'tanggal_penilaian' => '2026-12-01', 'catatan' => 'Sudah baik, latihan soal cerita lagi.'],
                ['mata_pelajaran' => 'Bahasa Indonesia', 'kategori' => 'quiz', 'skor' => 82, 'tanggal_penilaian' => '2026-12-03', 'catatan' => 'Struktur kalimat sudah semakin rapi.'],
                ['mata_pelajaran' => 'IPA', 'kategori' => 'ujian', 'skor' => 80, 'tanggal_penilaian' => '2026-12-05', 'catatan' => 'Pertahankan kemajuan belajar.'],
                ['mata_pelajaran' => 'Tryout Umum', 'kategori' => 'tryout', 'skor' => 81, 'tanggal_penilaian' => '2026-12-07', 'catatan' => 'Tingkatkan kecepatan mengerjakan soal.'],
            ],
            [
                ['mata_pelajaran' => 'Matematika', 'kategori' => 'tugas', 'skor' => 65, 'tanggal_penilaian' => '2026-12-01', 'catatan' => 'Perlu pendampingan pada materi pecahan.'],
                ['mata_pelajaran' => 'Bahasa Indonesia', 'kategori' => 'quiz', 'skor' => 68, 'tanggal_penilaian' => '2026-12-03', 'catatan' => 'Biasakan membaca instruksi dengan teliti.'],
                ['mata_pelajaran' => 'IPA', 'kategori' => 'ujian', 'skor' => 66, 'tanggal_penilaian' => '2026-12-05', 'catatan' => 'Ayo tingkatkan latihan secara bertahap.'],
                ['mata_pelajaran' => 'Tryout Umum', 'kategori' => 'tryout', 'skor' => 67, 'tanggal_penilaian' => '2026-12-07', 'catatan' => 'Bahas ulang soal yang masih keliru.'],
            ],
        ];

        $contohMurid = Murid::whereHas('user', fn ($query) => $query->whereIn('username', ['murid', 'murid_sd', 'murid_smp']))
            ->orderBy('id')->get();
        foreach ($contohMurid as $index => $murid) {
            foreach ($contohNilai[$index % count($contohNilai)] as $data) {
                $alreadySeeded = NilaiMurid::query()
                    ->where('murid_id', $murid->id)
                    ->where('mata_pelajaran', $data['mata_pelajaran'])
                    ->where('kategori', $data['kategori'])
                    ->whereDate('tanggal_penilaian', $data['tanggal_penilaian'])
                    ->exists();

                if (! $alreadySeeded) {
                    $murid->nilai()->create($data + ['guru_id' => $guru->id]);
                }
            }
        }
    }
}
