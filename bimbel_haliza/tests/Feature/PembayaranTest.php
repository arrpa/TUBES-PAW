<?php

namespace Tests\Feature;

use App\Models\Murid;
use App\Models\NilaiMurid;
use App\Models\User;
use Database\Seeders\MuridPrestasiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_and_owner_verification(): void
    {
        Storage::fake('local');
        $this->get('/register')->assertDontSee('Token peran')->assertSee('multipart/form-data');
        $data = [
            'name' => 'Murid Baru', 'username' => 'murid_baru', 'email' => 'baru@example.org',
            'password' => 'contoh123', 'password_confirmation' => 'contoh123',
            'role' => 'pemilik', 'status_pembayaran' => 'lunas',
        ];
        $this->post('/register', $data)->assertSessionHasErrors(['jenjang', 'bukti_pembayaran']);
        $this->post('/register', $data + ['jenjang' => 'sma'])->assertSessionHasErrors('jenjang');
        $data['jenjang'] = 'sd';
        foreach ([UploadedFile::fake()->create('file.pdf', 5, 'application/pdf'), UploadedFile::fake()->image('besar.jpg')->size(2049)] as $invalid) {
            $this->post('/register', $data + ['bukti_pembayaran' => $invalid])->assertSessionHasErrors('bukti_pembayaran');
        }
        $this->assertDatabaseCount('users', 0);
        $this->post('/register', $data + ['bukti_pembayaran' => UploadedFile::fake()->image('bukti.png')])
            ->assertRedirect(route('register'))->assertSessionHas('registration_pending');
        $this->get('/register')->assertSee('Menunggu verifikasi')->assertSee('Kembali ke halaman utama');
        $this->get('/register')->assertDontSee('Pendaftaran berhasil!');
        $user = User::sole();
        $this->assertGuest();
        $this->assertSame('sd', $user->murid->jenjang);
        $credentials = ['username' => $user->username, 'password' => $data['password']];
        $this->from('/login')->post('/login', $credentials)->assertSessionHasErrors('login');
        $this->get('/login')->assertSee('masih menunggu verifikasi');
        $this->assertGuest();
        $this->assertTrue($user->isMurid());
        $this->assertSame('belum_lunas', $user->status_pembayaran);
        Storage::disk('local')->assertExists($user->bukti_pembayaran);
        $url = route('users.update', $user);
        $edit = $user->only('name', 'username', 'email', 'role') + ['jenjang' => 'sd'];
        foreach ([$user, User::factory()->create(['role' => 'guru'])] as $other) {
            $this->actingAs($other)->get(route('users.bukti', $user))->assertForbidden();
            $this->put($url, $edit + ['status_pembayaran' => 'lunas'])->assertForbidden();
        }
        $owner = User::factory()->create(['role' => 'pemilik']);
        $this->actingAs($owner)->get('/users')->assertOk()->assertSee('Lihat bukti')
            ->assertSeeInOrder(['aria-controls="editor-'.$user->id.'"', 'Hapus</button>', 'id="edit-'.$user->id.'"', 'id="status-'.$user->id.'"', 'Simpan</button>', 'Batal</button>'], false);
        $this->get(route('users.bukti', $user))->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->put($url, $edit + ['status_pembayaran' => 'salah'])->assertSessionHasErrors('status_pembayaran');
        foreach (['lunas', 'belum_lunas'] as $status) {
            $this->put($url, $edit + ['status_pembayaran' => $status])->assertRedirect(route('users.index'));
            $this->assertSame($status, $user->fresh()->status_pembayaran);
            if ($status === 'lunas') {
                $this->post('/logout');
                $this->post('/login', $credentials)->assertRedirect(route('dashboard'));
                $this->assertAuthenticatedAs($user);
                $this->post('/logout');
                $this->actingAs($owner);
            }
        }
        $this->delete(route('users.destroy', $user))->assertRedirect(route('users.index'));
        Storage::disk('local')->assertMissing($user->bukti_pembayaran);
    }

    public function test_demo_students_have_only_scores_above_85(): void
    {
        $this->seed(MuridPrestasiSeeder::class);
        $this->seed(MuridPrestasiSeeder::class);
        foreach (array_keys(Murid::JENJANG) as $level) {
            $this->assertSame(3, Murid::where('jenjang', $level)->has('nilai', '=', 3)->count());
        }
        $this->assertGreaterThan(85, NilaiMurid::min('skor'));
    }
}
