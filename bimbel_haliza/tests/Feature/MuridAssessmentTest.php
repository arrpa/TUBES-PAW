<?php

namespace Tests\Feature;

use App\Models\Murid;
use App\Models\NilaiMurid;
use App\Models\User;
use Database\Seeders\MuridSeeder;
use Database\Seeders\NilaiMuridSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MuridAssessmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_can_manage_murid_profile_and_assessments(): void
    {
        $guru = User::factory()->create(['role' => 'guru']);

        $this->actingAs($guru)->get(route('murid.create'))->assertOk();

        $this->actingAs($guru)
            ->post(route('murid.store'), [
                'nama' => 'Murid Uji',
                'jenjang' => 'sd',
                'user_id' => null,
            ])
            ->assertRedirect(route('murid.index'));

        $murid = Murid::where('nama', 'Murid Uji')->firstOrFail();
        $this->actingAs($guru)->get(route('murid.edit', $murid))->assertOk();

        $this->actingAs($guru)
            ->post(route('murid.nilai.store', $murid), $this->nilaiPayload())
            ->assertRedirect(route('murid.show', $murid));

        $nilai = $murid->nilai()->firstOrFail();
        $this->assertSame($guru->id, $nilai->guru_id);

        $this->actingAs($guru)
            ->get(route('murid.show', $murid))
            ->assertOk()
            ->assertSee('Rapor Murid')
            ->assertSee('Murid Uji')
            ->assertSee('Matematika')
            ->assertSee('Berprestasi');

        $this->actingAs($guru)
            ->put(route('murid.nilai.update', [$murid, $nilai]), $this->nilaiPayload([
                'skor' => 72,
                'catatan' => 'Perlu latihan tambahan.',
            ]))
            ->assertRedirect(route('murid.show', $murid));

        $this->assertDatabaseHas('nilai_murid', [
            'id' => $nilai->id,
            'skor' => 72,
            'catatan' => 'Perlu latihan tambahan.',
        ]);

        $this->actingAs($guru)
            ->delete(route('murid.nilai.destroy', [$murid, $nilai]))
            ->assertRedirect(route('murid.show', $murid));

        $this->assertDatabaseCount('nilai_murid', 0);
    }

    public function test_student_can_only_view_their_own_report(): void
    {
        $student = User::factory()->create(['role' => 'murid']);
        $otherStudent = User::factory()->create(['role' => 'murid']);
        $ownProfile = $student->murid()->create(['nama' => $student->name, 'jenjang' => 'sd']);
        $otherProfile = $otherStudent->murid()->create(['nama' => $otherStudent->name, 'jenjang' => 'smp']);
        $this->addGrade($ownProfile, ['skor' => 88]);

        $this->actingAs($student)
            ->get(route('murid.rapor-saya'))
            ->assertOk()
            ->assertSee($student->name)
            ->assertSee('Matematika')
            ->assertSee('Berprestasi');

        $this->actingAs($student)->get(route('murid.index'))->assertForbidden();
        $this->actingAs($student)->get(route('murid.show', $otherProfile))->assertForbidden();
        $this->actingAs($student)->post(route('murid.nilai.store', $ownProfile), $this->nilaiPayload())->assertForbidden();
    }

    public function test_score_range_is_validated_and_performance_statistics_are_calculated(): void
    {
        $guru = User::factory()->create(['role' => 'guru']);
        $murid = Murid::create(['nama' => 'Murid Nilai', 'jenjang' => 'smp']);

        $this->actingAs($guru)
            ->post(route('murid.nilai.store', $murid), $this->nilaiPayload(['skor' => 101]))
            ->assertSessionHasErrors('skor');
        $this->assertDatabaseCount('nilai_murid', 0);

        $this->addGrade($murid, ['skor' => 90]);
        $this->addGrade($murid, ['skor' => 80, 'mata_pelajaran' => 'IPA']);
        $murid->load('nilai');

        $this->assertSame(85.0, $murid->rata_rata_nilai);
        $this->assertSame(90.0, $murid->nilai_tertinggi);
        $this->assertSame('A', $murid->predikat);
        $this->assertSame('Berprestasi', $murid->status_performa);

        $nearThreshold = Murid::create(['nama' => 'Nilai Ambang', 'jenjang' => 'sd']);
        $this->addGrade($nearThreshold, ['skor' => 84.99]);
        $this->addGrade($nearThreshold, ['skor' => 85, 'mata_pelajaran' => 'IPA']);
        $nearThreshold->load('nilai');
        $this->assertSame('Aman', $nearThreshold->status_performa);

        $needsAttention = Murid::create(['nama' => 'Perlu Perhatian', 'jenjang' => 'sd']);
        $this->addGrade($needsAttention, ['skor' => 69.99]);
        $this->assertSame('Perlu Perhatian', $needsAttention->status_performa);

        $ungraded = Murid::create(['nama' => 'Belum Dinilai', 'jenjang' => 'paud']);
        $this->assertNull($ungraded->rata_rata_nilai);
        $this->assertNull($ungraded->nilai_tertinggi);
        $this->assertSame('Belum Dinilai', $ungraded->status_performa);
    }

    public function test_murid_list_filters_by_name_and_performance_and_profile_deletion_cascades(): void
    {
        $guru = User::factory()->create(['role' => 'guru']);
        $aman = Murid::create(['nama' => 'Fokus Belajar', 'jenjang' => 'sd']);
        $belumDinilai = Murid::create(['nama' => 'Belum Ada Nilai', 'jenjang' => 'smp']);
        $nilai = $this->addGrade($aman, ['skor' => 80]);

        $this->actingAs($guru)
            ->get(route('murid.index', ['search' => 'Fokus', 'performa' => 'aman']))
            ->assertOk()
            ->assertSee('Fokus Belajar')
            ->assertDontSee('Belum Ada Nilai');

        $this->actingAs($guru)
            ->put(route('murid.update', $aman), [
                'nama' => 'Fokus Belajar Baru',
                'jenjang' => 'smp',
                'user_id' => null,
            ])
            ->assertRedirect(route('murid.show', $aman));

        $this->assertDatabaseHas('murid', [
            'id' => $aman->id,
            'nama' => 'Fokus Belajar Baru',
            'jenjang' => 'smp',
        ]);

        $this->actingAs($guru)
            ->delete(route('murid.destroy', $aman))
            ->assertRedirect(route('murid.index'));

        $this->assertDatabaseMissing('nilai_murid', ['id' => $nilai->id]);
    }

    public function test_student_export_uses_only_the_logged_in_students_profile(): void
    {
        $student = User::factory()->create(['role' => 'murid']);
        $profile = $student->murid()->create(['nama' => 'Rapor CSV', 'jenjang' => 'sd']);
        $this->addGrade($profile, ['catatan' => 'Hasil belajar baik.']);

        $this->actingAs($student)
            ->get(route('murid.rapor-saya.export'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->assertHeader('content-disposition', 'attachment; filename=rapor-rapor-csv.csv');
    }

    public function test_sample_assessment_seeder_is_repeatable(): void
    {
        (new UserSeeder)->run();
        (new MuridSeeder)->run();
        (new NilaiMuridSeeder)->run();

        $count = NilaiMurid::count();
        $this->assertGreaterThan(0, $count);

        (new NilaiMuridSeeder)->run();

        $this->assertSame($count, NilaiMurid::count());
    }

    /**
     * @return array<string, mixed>
     */
    private function nilaiPayload(array $attributes = []): array
    {
        return array_merge([
            'mata_pelajaran' => 'Matematika',
            'kategori' => 'tugas',
            'skor' => 90,
            'tanggal_penilaian' => '2026-12-01',
            'catatan' => 'Pemahaman baik.',
        ], $attributes);
    }

    private function addGrade(Murid $murid, array $attributes = []): NilaiMurid
    {
        return $murid->nilai()->create(array_merge($this->nilaiPayload(), [
            'guru_id' => User::factory()->create(['role' => 'guru'])->id,
        ], $attributes));
    }
}
