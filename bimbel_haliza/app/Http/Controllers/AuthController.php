<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $pending = false;
        $authenticated = Auth::attemptWhen($credentials, function (User $user) use (&$pending) {
            $pending = $user->isMurid() && $user->bukti_pembayaran && $user->status_pembayaran !== 'lunas';

            return ! $pending;
        });

        if (! $authenticated) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['login' => $pending
                    ? 'Pembayaranmu masih menunggu verifikasi pemilik bimbel. Silakan masuk lagi setelah disetujui.'
                    : 'Username atau password salah.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(): View
    {
        return view('auth.register', ['jenjangOptions' => Murid::JENJANG]);
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash', 'min:4', 'max:30', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'jenjang' => ['required', 'string', Rule::in(array_keys(Murid::JENJANG))],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'bukti_pembayaran' => ['bail', 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan garis bawah.',
            'username.min' => 'Username minimal 4 karakter.',
            'username.unique' => 'Username sudah dipakai.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'jenjang.required' => 'Pilih jenjang pendidikanmu.',
            'jenjang.in' => 'Jenjang yang dipilih tidak tersedia.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'bukti_pembayaran.required' => 'Bukti pembayaran wajib diunggah.',
            'bukti_pembayaran.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti_pembayaran.mimes' => 'Gunakan gambar JPG, PNG, atau WebP.',
            'bukti_pembayaran.max' => 'Ukuran gambar maksimal 2 MB.',
            'bukti_pembayaran.uploaded' => 'Unggahan gagal. Pilih gambar maksimal 2 MB.',
        ]);

        $path = $data['bukti_pembayaran']->store('bukti-pembayaran', 'local');
        if (! $path) {
            return back()->withInput($request->only('name', 'username', 'email', 'jenjang'))
                ->withErrors(['bukti_pembayaran' => 'Gambar gagal disimpan. Silakan coba lagi.']);
        }

        try {
            DB::transaction(function () use ($data, $path) {
                $user = User::create([
                    'name' => $data['name'],
                    'username' => $data['username'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                    'role' => 'murid',
                    'status_pembayaran' => 'belum_lunas',
                    'bukti_pembayaran' => $path,
                ]);
                $user->murid()->create(['nama' => $user->name, 'jenjang' => $data['jenjang']]);
            });
        } catch (\Throwable $error) {
            Storage::disk('local')->delete($path);
            throw $error;
        }

        return redirect()->route('register')->with('registration_pending', true);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
