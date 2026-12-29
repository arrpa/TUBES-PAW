<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    private function authorizeOwner(): void
    {
        if (auth()->user()?->role !== 'pemilik') {
            abort(403, 'Hanya pemilik yang dapat mengelola data pengguna.');
        }
    }

    /**
     * Status pembayaran hanya berlaku untuk murid.
     * Untuk pemilik dan guru, nilainya selalu dikembalikan ke default.
     */
    private function statusFor(string $role, ?string $status): string
    {
        return $role === 'murid' && $status === 'lunas' ? 'lunas' : 'belum_lunas';
    }

    /**
     * Simpan/perbarui profil murid (jenjang) mengikuti akunnya.
     * Profil hanya berlaku untuk peran murid; peran lain profilnya dihapus.
     */
    private function syncMuridProfile(User $user, string $role, ?string $jenjang): void
    {
        if ($role !== 'murid') {
            $user->murid()->delete();

            return;
        }

        $user->murid()->updateOrCreate([], [
            'nama' => $user->name,
            'jenjang' => $jenjang ?: 'paud',
        ]);
    }

    public function index()
    {
        $this->authorizeOwner();

        // Urutan: pemilik, guru, murid; di dalam peran diurutkan berdasarkan nama.
        // Diurutkan lewat collection supaya jalan di MySQL maupun SQLite.
        $order = ['pemilik' => 0, 'guru' => 1, 'murid' => 2];

        $users = User::with('murid')
            ->orderBy('name')
            ->get()
            ->sortBy(fn (User $user) => $order[$user->role] ?? 3)
            ->values();

        return view('users.index', [
            'users' => $users,
            'jenjangOptions' => Murid::JENJANG,
        ]);
    }

    public function bukti(User $user)
    {
        $this->authorizeOwner();
        $disk = Storage::disk('local');
        abort_unless($user->isMurid() && $user->bukti_pembayaran && $disk->exists($user->bukti_pembayaran), 404);

        return $disk->response($user->bukti_pembayaran, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; sandbox",
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeOwner();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:pemilik,guru,murid',
            'status_pembayaran' => 'nullable|in:belum_lunas,lunas',
            'jenjang' => 'required_if:role,murid|nullable|in:paud,sd,smp',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status_pembayaran' => $this->statusFor($validated['role'], $validated['status_pembayaran'] ?? null),
            'password' => Hash::make($validated['password']),
        ]);

        $this->syncMuridProfile($user, $validated['role'], $validated['jenjang'] ?? null);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeOwner();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'role' => $user->is($request->user()) ? 'required|in:pemilik' : 'required|in:pemilik,guru,murid',
            'status_pembayaran' => 'nullable|in:belum_lunas,lunas',
            'jenjang' => 'required_if:role,murid|nullable|in:paud,sd,smp',
            'password' => 'nullable|string|min:6',
        ], [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'jenjang.required_if' => 'Pilih jenjang pendidikan untuk murid.',
            'jenjang.in' => 'Pilih jenjang pendidikan yang tersedia.',
            'status_pembayaran.in' => 'Pilih status pembayaran yang tersedia.',
            'role.in' => $user->is($request->user())
                ? 'Peran akun yang sedang login tidak bisa diubah.'
                : 'Pilih peran yang tersedia.',
        ], [
            'name' => 'Nama', 'username' => 'Username', 'email' => 'Email',
            'role' => 'Peran', 'password' => 'Password baru',
        ]);

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status_pembayaran' => $this->statusFor($validated['role'], $validated['status_pembayaran'] ?? $user->status_pembayaran),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        $this->syncMuridProfile($user, $validated['role'], $validated['jenjang'] ?? null);

        $message = 'Data pengguna berhasil diperbarui.';
        if ($request->expectsJson()) {
            $request->session()->flash('success', $message);

            return response()->json(['saved' => true]);
        }

        return redirect()->route('users.index')->with('success', $message);
    }

    public function destroy(User $user)
    {
        $this->authorizeOwner();

        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')->with('error', 'Akun yang sedang login tidak bisa dihapus.');
        }

        $user->murid()->delete();
        $user->delete();
        if ($user->bukti_pembayaran) {
            Storage::disk('local')->delete($user->bukti_pembayaran);
        }

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
