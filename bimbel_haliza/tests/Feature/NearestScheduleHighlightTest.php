<?php

namespace Tests\Feature;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class NearestScheduleHighlightTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    /**
     * Senin, 15:10 — kelas 15:00-16:30 sedang berlangsung.
     */
    public function test_kelas_sedang_berlangsung_dipilih_sebagai_hari_ini(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-07 15:10:00'));

        $this->schedule('Calistung', 'senin', '08:00', '09:30');
        $this->schedule('Matematika', 'senin', '15:00', '16:30');

        $highlight = Schedule::nearestHighlight();

        $this->assertNotNull($highlight);
        $this->assertSame('Matematika', $highlight['schedule']->subject);
        $this->assertSame('Hari Ini', $highlight['label']);
    }

    /**
     * Senin, 13:00 — kelas berikutnya hari itu tetap "Hari Ini".
     */
    public function test_kelas_berikutnya_hari_ini_dilabeli_hari_ini(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-07 13:00:00'));

        $this->schedule('Matematika', 'senin', '15:00', '16:30');

        $highlight = Schedule::nearestHighlight();

        $this->assertNotNull($highlight);
        $this->assertSame('Matematika', $highlight['schedule']->subject);
        $this->assertSame('Hari Ini', $highlight['label']);
    }

    /**
     * Senin, 20:00 — semua kelas hari ini selesai, tampilkan besok.
     */
    public function test_setelah_kelas_terakhir_hari_ini_dilabeli_besok(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-07 20:00:00'));

        $this->schedule('Matematika', 'senin', '15:00', '16:30');
        $this->schedule('Bahasa Inggris', 'selasa', '16:00', '17:30');

        $highlight = Schedule::nearestHighlight();

        $this->assertNotNull($highlight);
        $this->assertSame('Bahasa Inggris', $highlight['schedule']->subject);
        $this->assertSame('Besok', $highlight['label']);
    }

    /**
     * Sabtu, 12:00 — hari Sabtu sudah selesai dan Minggu libur,
     * jadi lompat ke hari bimbel berikutnya (Senin).
     */
    public function test_akhir_pekan_melompati_hari_libur(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-12 12:00:00'));

        $this->schedule('Tryout', 'sabtu', '09:00', '11:00');
        $this->schedule('Calistung', 'senin', '08:00', '09:30');

        $highlight = Schedule::nearestHighlight();

        $this->assertNotNull($highlight);
        $this->assertSame('Calistung', $highlight['schedule']->subject);
        $this->assertSame('Senin', $highlight['label']);
    }

    public function test_tanpa_jadwal_highlight_bernilai_null(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-07 10:00:00'));

        $this->assertNull(Schedule::nearestHighlight());
    }

    public function test_highlight_tampil_untuk_semua_akun_termasuk_murid(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-07 15:10:00'));

        $this->schedule('Matematika', 'senin', '15:00', '16:30');

        $this->actingAs(User::factory()->create(['role' => 'murid']))
            ->get(route('schedules.index'))
            ->assertOk()
            ->assertSee('Jadwal terdekat')
            ->assertSee('Hari Ini');
    }

    private function schedule(string $subject, string $day, string $start, string $end): Schedule
    {
        return Schedule::create([
            'subject' => $subject,
            'level' => 'sd',
            'day' => $day,
            'start_time' => $start,
            'end_time' => $end,
        ]);
    }
}
