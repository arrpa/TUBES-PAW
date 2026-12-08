<?php

namespace Database\Seeders;

use App\Models\Schedule;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    /**
     * Contoh jadwal mata pelajaran Bimbel Haliza.
     */
    public function run(): void
    {
        $schedules = [
            [
                'subject' => 'Calistung',
                'level' => 'paud',
                'day' => 'senin',
                'start_time' => '08:00',
                'end_time' => '09:30',
                'teacher' => 'Bu Rina',
                'room' => 'Ruang 1',
                'note' => 'Bawa buku tulis dan pensil warna.',
            ],
            [
                'subject' => 'Matematika',
                'level' => 'sd',
                'day' => 'senin',
                'start_time' => '15:00',
                'end_time' => '16:30',
                'teacher' => 'Pak Andi',
                'room' => 'Ruang 2',
                'note' => null,
            ],
            [
                'subject' => 'Bahasa Inggris',
                'level' => 'sd',
                'day' => 'selasa',
                'start_time' => '16:00',
                'end_time' => '17:30',
                'teacher' => 'Bu Sari',
                'room' => 'Ruang 2',
                'note' => null,
            ],
            [
                'subject' => 'IPA',
                'level' => 'smp',
                'day' => 'selasa',
                'start_time' => '17:30',
                'end_time' => '19:00',
                'teacher' => 'Pak Dimas',
                'room' => 'Ruang 3',
                'note' => 'Bab 4: Sistem pencernaan.',
            ],
            [
                'subject' => 'Calistung',
                'level' => 'paud',
                'day' => 'rabu',
                'start_time' => '08:00',
                'end_time' => '09:30',
                'teacher' => 'Bu Rina',
                'room' => 'Ruang 1',
                'note' => null,
            ],
            [
                'subject' => 'Bahasa Indonesia',
                'level' => 'sd',
                'day' => 'rabu',
                'start_time' => '15:00',
                'end_time' => '16:30',
                'teacher' => 'Bu Sari',
                'room' => 'Ruang 2',
                'note' => null,
            ],
            [
                'subject' => 'Matematika',
                'level' => 'smp',
                'day' => 'kamis',
                'start_time' => '17:00',
                'end_time' => '18:30',
                'teacher' => 'Pak Andi',
                'room' => 'Ruang 3',
                'note' => 'Latihan soal HOTS.',
            ],
            [
                'subject' => 'Bahasa Inggris',
                'level' => 'smp',
                'day' => 'jumat',
                'start_time' => '16:00',
                'end_time' => '17:30',
                'teacher' => 'Bu Sari',
                'room' => 'Ruang 3',
                'note' => null,
            ],
            [
                'subject' => 'Tryout',
                'level' => 'smp',
                'day' => 'sabtu',
                'start_time' => '09:00',
                'end_time' => '11:00',
                'teacher' => 'Tim Guru',
                'room' => 'Aula',
                'note' => 'Tryout persiapan ujian sekolah.',
            ],
        ];

        foreach ($schedules as $schedule) {
            Schedule::updateOrCreate(
                [
                    'subject' => $schedule['subject'],
                    'day' => $schedule['day'],
                    'start_time' => $schedule['start_time'],
                ],
                $schedule
            );
        }
    }
}
