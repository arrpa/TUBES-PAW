<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserJenjangTest extends TestCase
{
    use RefreshDatabase;

    private function pemilik(): User
    {
        return User::factory()->create(['role' => 'pemilik']);
    }

    /**
     * @return array<string, mixed>
     */
    private function muridPayload(array $attributes = []): array
    {
        return array_merge([
            'name' => 'Murid Baru',
            'username' => 'murid_baru',
            'email' => 'muridbaru@bimbelhaliza.test',
            'role' => 'murid',
            'status_pembayaran' => 'belum_lunas',
            'jenjang' => 'sd',
            'password' => 'rahasia123',
        ], $attributes);
    }

    public function test_pemilik_dapat_menambah_murid_dengan_jenjang(): void
    {
        $this->actingAs($this->pemilik())
            ->post(route('users.store'), $this->muridPayload())
            ->assertRedirect(route('users.index'));

        $user = User::where('username', 'murid_baru')->firstOrFail();

        $this->assertDatabaseHas('murid', [
            'user_id' => $user->id,
            'jenjang' => 'sd',
        ]);
    }

    public function test_jenjang_wajib_untuk_peran_murid(): void
    {
        $this->actingAs($this->pemilik())
            ->post(route('users.store'), $this->muridPayload(['jenjang' => '']))
            ->assertSessionHasErrors('jenjang');

        $this->assertDatabaseMissing('users', ['username' => 'murid_baru']);
    }

    public function test_jenjang_tidak_wajib_untuk_peran_lain(): void
    {
        $this->actingAs($this->pemilik())
            ->post(route('users.store'), $this->muridPayload([
                'username' => 'guru_baru',
                'email' => 'gurubaru@bimbelhaliza.test',
                'role' => 'guru',
                'jenjang' => '',
            ]))
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', ['username' => 'guru_baru', 'role' => 'guru']);
        $this->assertDatabaseCount('murid', 0);
    }

    public function test_halaman_data_pengguna_menampilkan_jenjang(): void
    {
        $murid = User::factory()->create(['role' => 'murid', 'name' => 'Anak SD']);
        $murid->murid()->create(['nama' => 'Anak SD', 'jenjang' => 'sd']);

        $this->actingAs($this->pemilik())
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Data Pengguna')
            ->assertSee('Sekolah Dasar');
    }

    public function test_popup_edit_reports_errors_and_accepts_corrections(): void
    {
        $owner = $this->pemilik();
        $student = User::factory()->create(['role' => 'murid']);
        $url = route('users.update', $student);
        $this->actingAs($owner)->get('/users')->assertSee('id="edit-validation"', false);
        $this->putJson($url, $this->muridPayload([
            'name' => '', 'username' => $owner->username, 'email' => $owner->email,
            'jenjang' => '', 'password' => 'abc',
        ]))->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'username', 'email', 'jenjang', 'password'])
            ->assertJsonPath('errors.email.0', 'Email sudah digunakan oleh akun lain.');
        $this->assertSame($student->name, $student->fresh()->name);
        $this->putJson($url, $this->muridPayload())->assertOk()->assertJson(['saved' => true]);
        $this->assertSame('Murid Baru', $student->fresh()->name);
    }

    public function test_dashboard_murid_menampilkan_jenjangnya(): void
    {
        $murid = User::factory()->create(['role' => 'murid', 'name' => 'Anak SMP']);
        $murid->murid()->create(['nama' => 'Anak SMP', 'jenjang' => 'smp']);

        $this->actingAs($murid)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Jenjang: SMP');
    }
}
