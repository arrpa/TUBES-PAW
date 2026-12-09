<?php

namespace Tests\Feature;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function makeSchedule(array $attributes = []): Schedule
    {
        return Schedule::create(array_merge([
            'subject' => 'Matematika',
            'level' => 'sd',
            'day' => 'senin',
            'start_time' => '15:00',
            'end_time' => '16:30',
            'teacher' => 'Pak Andi',
            'room' => 'Ruang 2',
        ], $attributes));
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(array $attributes = []): array
    {
        return array_merge([
            'subject' => 'Bahasa Indonesia',
            'level' => 'sd',
            'day' => 'rabu',
            'start_time' => '15:00',
            'end_time' => '16:30',
            'teacher' => 'Bu Sari',
            'room' => 'Ruang 2',
            'note' => null,
        ], $attributes);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('schedules.index'))->assertRedirect(route('login'));
    }

    public function test_murid_can_view_schedule_but_has_no_management_actions(): void
    {
        $this->makeSchedule();

        $response = $this->actingAs($this->userWithRole('murid'))
            ->get(route('schedules.index'));

        $response->assertOk();
        $response->assertSee('Jadwal Mata Pelajaran');
        $response->assertSee('Matematika');
        $response->assertDontSee('Tambah jadwal');
        $response->assertDontSee('Edit');
    }

    public function test_murid_cannot_create_edit_or_delete_schedule(): void
    {
        $murid = $this->userWithRole('murid');
        $schedule = $this->makeSchedule();

        $this->actingAs($murid)->get(route('schedules.create'))->assertForbidden();
        $this->actingAs($murid)->post(route('schedules.store'), $this->payload())->assertForbidden();
        $this->actingAs($murid)->get(route('schedules.edit', $schedule))->assertForbidden();
        $this->actingAs($murid)->put(route('schedules.update', $schedule), $this->payload())->assertForbidden();
        $this->actingAs($murid)->delete(route('schedules.destroy', $schedule))->assertForbidden();

        $this->assertDatabaseCount('schedules', 1);
    }

    public function test_guru_can_create_update_and_delete_schedule(): void
    {
        $guru = $this->userWithRole('guru');

        $this->actingAs($guru)
            ->post(route('schedules.store'), $this->payload())
            ->assertRedirect(route('schedules.index'));

        $this->assertDatabaseHas('schedules', [
            'subject' => 'Bahasa Indonesia',
            'day' => 'rabu',
            'level' => 'sd',
        ]);

        $schedule = Schedule::firstOrFail();

        $this->actingAs($guru)->get(route('schedules.edit', $schedule))->assertOk();

        $this->actingAs($guru)
            ->put(route('schedules.update', $schedule), $this->payload([
                'subject' => 'IPA',
                'day' => 'kamis',
            ]))
            ->assertRedirect(route('schedules.index'));

        $this->assertDatabaseHas('schedules', ['id' => $schedule->id, 'subject' => 'IPA']);

        $this->actingAs($guru)
            ->delete(route('schedules.destroy', $schedule))
            ->assertRedirect(route('schedules.index'));

        $this->assertDatabaseCount('schedules', 0);
    }

    public function test_delete_confirmation_dialog_is_only_available_for_managers(): void
    {
        $this->makeSchedule();

        $this->actingAs($this->userWithRole('guru'))
            ->get(route('schedules.index'))
            ->assertOk()
            ->assertSee('Hapus mata pelajaran ini?')
            ->assertSee('Ya, hapus');

        $this->actingAs($this->userWithRole('murid'))
            ->get(route('schedules.index'))
            ->assertOk()
            ->assertDontSee('Hapus mata pelajaran ini?');
    }

    public function test_pemilik_can_add_schedule(): void
    {
        $pemilik = $this->userWithRole('pemilik');

        $this->actingAs($pemilik)->get(route('schedules.create'))->assertOk();

        $this->actingAs($pemilik)
            ->post(route('schedules.store'), $this->payload())
            ->assertRedirect(route('schedules.index'));

        $this->assertDatabaseCount('schedules', 1);
    }

    public function test_end_time_must_be_after_start_time(): void
    {
        $guru = $this->userWithRole('guru');

        $this->actingAs($guru)
            ->post(route('schedules.store'), $this->payload([
                'start_time' => '16:00',
                'end_time' => '15:00',
            ]))
            ->assertSessionHasErrors('end_time');

        $this->assertDatabaseCount('schedules', 0);
    }
}
