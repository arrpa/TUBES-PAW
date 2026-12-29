@extends('layouts.app')

@section('title', 'Daftar')
@section('body-class', 'body-login')

@section('content')
<div class="login-page">
    <section class="login-side" aria-label="Tentang Bimbel Haliza">
        @include('partials.brand', ['tagline' => 'Ceria belajar, hebat berprestasi'])

        <div class="side-body">
            <h1>Bergabung dengan Bimbel Haliza.</h1>
            <span class="side-rule" aria-hidden="true"></span>
            <p>Daftar sebagai murid dan unggah bukti pembayaran untuk diperiksa pemilik bimbel.</p>

            <ul class="stage-list" aria-label="Jenjang belajar">
                <li>Balita &amp; PAUD</li>
                <li>SD kelas 1–6</li>
                <li>SMP kelas 7–9</li>
            </ul>
        </div>
    </section>

    <main class="login-panel">
        <div class="login-card">
            <h2>Buat akun baru</h2>
            <p class="login-sub">Isi data di bawah untuk mulai belajar.</p>

            <form class="login-form" method="POST" action="{{ route('register.submit') }}" enctype="multipart/form-data">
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
                    <label for="jenjang">Jenjang pendidikan</label>
                    <select id="jenjang" name="jenjang" class="ctrl" required>
                        <option value="">Pilih jenjang</option>
                        @foreach ($jenjangOptions as $key => $label)
                            <option value="{{ $key }}" @selected(old('jenjang') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('jenjang') <p class="field-error">{{ $message }}</p> @enderror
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
                    <label for="bukti_pembayaran">Bukti pembayaran</label>
                    <input id="bukti_pembayaran" name="bukti_pembayaran" type="file"
                        accept="image/jpeg,image/png,image/webp" aria-describedby="petunjuk-bukti" required>
                    <p id="petunjuk-bukti" class="field-help">JPG, PNG, atau WebP, maksimal 2 MB. Tutupi informasi sensitif seperti saldo rekening.</p>
                    @error('bukti_pembayaran') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <button class="btn btn-primary btn-block" type="submit">Daftar</button>
            </form>

            <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div>
    </main>
</div>
@if (session('registration_pending'))
    <dialog id="registration-pending" aria-labelledby="pending-title" aria-describedby="pending-copy" open>
        <span class="role-chip role-pemilik">Menunggu verifikasi</span>
        <h2 id="pending-title">Pendaftaran berhasil!</h2>
        <p id="pending-copy">Bukti pembayaranmu sudah kami terima. Tunggu sampai pemilik bimbel memverifikasi pembayaranmu. Setelah itu, pilih <strong>Masuk</strong> di halaman utama.</p>
        <a href="{{ route('landing') }}" class="btn btn-primary btn-block" autofocus>Kembali ke halaman utama</a>
    </dialog>
    @push('scripts')
        <script>
            const pending = document.getElementById('registration-pending');
            if (pending.showModal) {
                pending.close();
                pending.showModal();
                pending.addEventListener('cancel', () => location.assign(pending.querySelector('a').href));
            }
        </script>
    @endpush
@endif
@endsection
