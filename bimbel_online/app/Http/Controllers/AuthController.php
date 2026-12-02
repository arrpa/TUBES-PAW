<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Data login sementara (belum pakai database)
    private const USERS = [
        'admin' => ['password' => 'admin123', 'name' => 'Admin'],
        'siswa' => ['password' => 'siswa123', 'name' => 'Siswa Bimbel'],
    ];

    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('user')) {
            return redirect()->route('dashboard');
        }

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

        $user = self::USERS[$credentials['username']] ?? null;

        if ($user === null || ! hash_equals($user['password'], $credentials['password'])) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['login' => 'Username atau password salah.']);
        }

        $request->session()->regenerate();
        $request->session()->put('user', [
            'username' => $credentials['username'],
            'name' => $user['name'],
        ]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}