<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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

    public function index()
    {
        $this->authorizeOwner();

        // Urutan: pemilik, guru, murid; di dalam peran diurutkan berdasarkan nama.
        // Diurutkan lewat collection supaya jalan di MySQL maupun SQLite.
        $order = ['pemilik' => 0, 'guru' => 1, 'murid' => 2];

        $users = User::orderBy('name')
            ->get()
            ->sortBy(fn (User $user) => $order[$user->role] ?? 3)
            ->values();

        return view('users.index', compact('users'));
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
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status_pembayaran' => $this->statusFor($validated['role'], $validated['status_pembayaran'] ?? null),
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeOwner();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:pemilik,guru,murid',
            'status_pembayaran' => 'nullable|in:belum_lunas,lunas',
            'password' => 'nullable|string|min:6',
        ]);

        // Pemilik tidak boleh menurunkan perannya sendiri, supaya tidak terkunci dari halaman ini.
        if ($user->id === auth()->id() && $validated['role'] !== 'pemilik') {
            return redirect()->route('users.index')
                ->with('error', 'Peran akun yang sedang login tidak bisa diubah.');
        }

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status_pembayaran' => $this->statusFor($validated['role'], $validated['status_pembayaran'] ?? null),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->authorizeOwner();

        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')->with('error', 'Akun yang sedang login tidak bisa dihapus.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}