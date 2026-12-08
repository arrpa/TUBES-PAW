@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="login">
    <section class="login-brand">
        <a class="brand" href="{{ route('login') }}">
            <span class="brand-mark" aria-hidden="true"></span>
            Bimbel Haliza
        </a>
        <div class="login-brand-text">
            <h1>Belajar lebih terarah, dari mana saja.</h1>
            <p>Masuk untuk melihat kelas, jadwal, dan promo terbaru.</p>
        </div>
    </section>

    <main class="login-panel">
        <form class="login-form" method="POST" action="{{ route('login.submit') }}" novalidate>
            @csrf
            <h2>Masuk ke akun</h2>

            @if ($errors->any())
                <div class="alert" role="alert">{{ $errors->first() }}</div>
            @endif

            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}"
                    autocomplete="username" autofocus required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password"
                    autocomplete="current-password" required>
            </div>

            <button class="btn" type="submit">Masuk</button>

            <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>

            <p class="hint">Akun demo: pemilik / pemilik123, guru / guru123, murid / murid123</p>
        </form>
    </main>
</div>
@endsection
