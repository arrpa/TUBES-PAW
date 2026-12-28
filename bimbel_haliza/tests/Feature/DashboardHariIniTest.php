<?php

namespace Tests\Feature;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardHariIniTest extends TestCase
{
    use RefreshDatabase;

    public function test_kegiatan_hari_ini_sesuai_peran_dan_jam(): void
    {
        $this->travelTo(now()->parse('2026-12-28 10:00'));
        foreach ([
            ['senin', 'sd', 'IPA', 'Bu Rina', '13:00', '14:00'],
            ['senin', 'smp', 'Fisika', 'Pak Andi', '08:00', '09:00'],
            ['senin', 'sd', 'Matematika', 'Pak Andi', '10:00', '11:00'],
            ['selasa', 'sd', 'Bahasa Inggris', 'Bu Rina', '09:00', '10:00'],
        ] as [$day, $level, $subject, $teacher, $start_time, $end_time]) {
            Schedule::create(compact('day', 'level', 'subject', 'teacher', 'start_time', 'end_time'));
        }

        $owner = User::factory()->create(['role' => 'pemilik']);
        $teacher = User::factory()->create(['role' => 'guru', 'name' => 'Bu Rina']);
        $student = User::factory()->create(['role' => 'murid']);
        $student->murid()->create(['nama' => $student->name, 'jenjang' => 'sd']);
        $this->actingAs($owner)->get('/users')->assertOk()->assertDontSee('Belum ada bukti');
        $this->get('/dashboard')->assertOk()->assertSee('Senin, 28 Desember 2026')
            ->assertSeeInOrder(['Fisika', 'Selesai', 'Matematika', 'Sedang berlangsung', 'IPA', 'Akan datang'])
            ->assertDontSee('Bahasa Inggris');
        $this->actingAs($teacher)->get('/dashboard')->assertOk()->assertSee('IPA')
            ->assertDontSee('Matematika')->assertDontSee('Fisika')->assertDontSee('Bahasa Inggris');
        $this->actingAs($student)->get('/dashboard')->assertOk()->assertSee('Matematika')
            ->assertSee('IPA')->assertDontSee('Fisika')->assertDontSee('Bahasa Inggris');
        $this->travelTo(now()->addDays(6));
        $this->get('/dashboard')->assertOk()->assertSee('Tidak ada kelas untukmu hari ini');
    }
}
