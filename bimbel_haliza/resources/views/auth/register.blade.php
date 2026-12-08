@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="login">
    <section class="login-brand">
        <a class="brand" href="{{ route('login') }}">
            <span class="brand-mark" aria-hidden="true"></span>
            Bimbel Haliza
        </a>
        <div class="login-brand-text">
            <h1>Bergabung dengan Bimbel Haliza.</h1>
            <p>Daftar dengan token dari pemilik bimbel sesuai peranmu.</p>
        </div>
    </section>

    <main class="login-panel">
        <form class="login-form" method="POST" action="{{ route('register.submit') }}" novalidate>
            @csrf
            <h2>Buat akun</h2>

            <div class="field">
                <label for="name">Nama lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}"
                    autocomplete="name" autofocus required>
                @error('name') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}"
                    autocomplete="username" required>
                @error('username') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                    autocomplete="email" required>
                @error('email') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password"
                    autocomplete="new-password" required>
                @error('password') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Konfirmasi password</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                    autocomplete="new-password" required>
            </div>

            <div class="field">
                <label for="token">Token peran</label>
                <input id="token" name="token" type="text" value="{{ old('token') }}"
                    autocomplete="off" required>
                @error('token')
                    <p class="field-error">{{ $message }}</p>
                @else
                    <p class="field-help">Token pemilik, guru, atau murid diberikan oleh pemilik bimbel.</p>
                @enderror
            </div>

            <button class="btn" type="submit">Daftar</button>

            <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </form>
    </main>
</div>
@endsection
