@extends('layouts.app')

@section('title', 'Daftar')
@section('body-class', 'body-login')

@section('content')
<div class="login-page">
    <section class="login-side" aria-label="Tentang Bimbel Haliza">
        <span class="side-sun" aria-hidden="true"></span>

        @include('partials.brand', ['tagline' => 'Ceria belajar, hebat berprestasi'])

        <div class="side-body">
            <h1>Bergabung dengan Bimbel Haliza.</h1>
            <p>Daftar dengan token dari pemilik bimbel sesuai peranmu.</p>

            <ul class="stage-list" aria-label="Jenjang belajar">
                <li><span class="dot dot-coral"></span>Balita &amp; PAUD</li>
                <li><span class="dot dot-yellow"></span>SD kelas 1–6</li>
                <li><span class="dot dot-mint"></span>SMP kelas 7–9</li>
            </ul>
        </div>
    </section>

    <main class="login-panel">
        <div class="login-card">
            <h2>Buat akun baru</h2>
            <p class="login-sub">Isi data di bawah untuk mulai belajar.</p>

            <form class="login-form" method="POST" action="{{ route('register.submit') }}" novalidate>
                @csrf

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

                <button class="btn btn-primary btn-block" type="submit">Daftar</button>
            </form>

            <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div>
    </main>
</div>
@endsection
