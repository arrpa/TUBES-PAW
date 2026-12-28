<?php

namespace Tests\Feature;

use App\Models\Murid;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_navigate_landing_and_auth_pages(): void
    {
        $response = $this->get('/')->assertOk()->assertViewIs('landing');
        foreach (['program', 'murid-berprestasi', 'promo'] as $id) {
            $response->assertSee('href="#'.$id.'"', false)->assertSee('id="'.$id.'"', false);
        }
        foreach (['register', 'login'] as $route) {
            $response->assertSee('href="'.route($route).'"', false);
            $this->get(route($route))->assertOk();
        }
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_achievement_counts_use_average_without_showing_names(): void
    {
        foreach ([[80, 90], [80, 89]] as $scores) {
            $murid = Murid::create(['nama' => 'Nama Rahasia', 'jenjang' => 'sd']);
            foreach ($scores as $score) {
                $murid->nilai()->create([
                    'mata_pelajaran' => 'IPA', 'kategori' => 'tugas',
                    'skor' => $score, 'tanggal_penilaian' => today(),
                ]);
            }
        }
        $this->get('/')->assertOk()->assertDontSee('Nama Rahasia')
            ->assertViewHas('prestasi', fn ($counts) => $counts->all() === ['sd' => 1]);
    }

    public function test_dashboard_keeps_internal_navigation_only(): void
    {
        $user = User::factory()->create(['role' => 'guru']);
        $this->actingAs($user)->get('/')->assertRedirect(route('dashboard'));
        $this->get('/dashboard')->assertOk()->assertSee('Halo, '.$user->name)
            ->assertSee('Jadwal')->assertSee('Kelas')->assertSee('Kelola murid')
            ->assertDontSee('Program')->assertDontSee('Murid Berprestasi')->assertDontSee('Promo');
        $this->post('/logout')->assertRedirect(route('landing'));
    }
}
