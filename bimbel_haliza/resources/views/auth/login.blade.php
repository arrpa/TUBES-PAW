@extends('layouts.app')

@section('title', 'Masuk')
@section('body-class', 'body-login')

@section('content')
<div class="login-page">
    <section class="login-side" aria-label="Tentang Bimbel Haliza">
        <span class="side-sun" aria-hidden="true"></span>

        @include('partials.brand', ['tagline' => 'Ceria belajar, hebat berprestasi'])

        <div class="side-body">
            <h1>Belajar jadi seru, dari mana saja.</h1>
            <p>Kelas interaktif dan kakak tutor yang ramah untuk anak Balita sampai SMP.</p>

            <ul class="stage-list" aria-label="Jenjang belajar">
                <li><span class="dot dot-coral"></span>Balita &amp; PAUD</li>
                <li><span class="dot dot-yellow"></span>SD kelas 1–6</li>
                <li><span class="dot dot-mint"></span>SMP kelas 7–9</li>
            </ul>
        </div>
    </section>

    <main class="login-panel">
        <div class="login-card">
            <h2>Yuk, masuk ke kelasmu!</h2>
            <p class="login-sub">Masukkan username dan password kamu.</p>

            <form class="login-form" method="POST" action="{{ route('login.submit') }}" novalidate>
                @csrf

                @if ($errors->any())
                    <div class="alert" role="alert">{{ $errors->first() }}</div>
                @endif

                <div class="field">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" value="{{ old('username') }}"
                        placeholder="Contoh: murid" autocomplete="username" autofocus required>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input id="password" name="password" type="password"
                            placeholder="Masukkan password" autocomplete="current-password" required>
                        <button type="button" class="toggle-pass" id="togglePassword"
                            aria-label="Tampilkan atau sembunyikan password">Lihat</button>
                    </div>
                </div>

                <button class="btn btn-primary btn-block" type="submit">Masuk</button>
            </form>

            <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>

            <div class="demo-box">
                <p>Akun contoh, klik untuk mengisi:</p>
                <div class="demo-chips">
                    <button type="button" class="demo-chip" data-user="murid" data-pass="murid123">
                        <strong>Murid</strong> murid / murid123
                    </button>
                    <button type="button" class="demo-chip" data-user="guru" data-pass="guru123">
                        <strong>Guru</strong> guru / guru123
                    </button>
                    <button type="button" class="demo-chip" data-user="pemilik" data-pass="pemilik123">
                        <strong>Pemilik</strong> pemilik / pemilik123
                    </button>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const passInput = document.getElementById('password');
    const toggleBtn = document.getElementById('togglePassword');
    const userInput = document.getElementById('username');

    if (passInput && toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = passInput.type === 'password';
            passInput.type = isHidden ? 'text' : 'password';
            toggleBtn.textContent = isHidden ? 'Sembunyikan' : 'Lihat';
        });
    }

    document.querySelectorAll('.demo-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
            userInput.value = chip.dataset.user || '';
            passInput.value = chip.dataset.pass || '';
            userInput.focus();
        });
    });
});
</script>
@endpush
