@extends('layouts.app')

@section('title', 'Program dan Prestasi')
@section('body-class', 'landing')

@section('content')
    <header class="navbar">
        <div class="navbar-inner">
            @include('partials.brand')
            <nav class="nav-links" aria-label="Menu utama">
                <a href="#program">Program</a>
                <a href="#murid-berprestasi">Murid Berprestasi</a>
                <a href="#promo">Promo</a>
            </nav>
            <div class="nav-user">
                <a class="btn btn-outline" href="{{ route('register') }}">Daftar</a>
                <a class="btn btn-primary" href="{{ route('login') }}">Masuk</a>
            </div>
        </div>
    </header>

    <main class="page">
        <section class="dash-hero" aria-label="Sambutan">
            <h1>Belajar ceria bersama <span>Bimbel Haliza</span></h1>
            <p>Dari mengenal huruf hingga berlatih soal olimpiade, pilih kelas sesuai tahap belajar anak.</p>
            <div class="hero-actions">
                <a href="#program" class="btn btn-yellow">Lihat program</a>
            </div>
        </section>

        <section id="program" class="section" aria-labelledby="jenjang-heading">
            <h2 id="jenjang-heading">Program belajar</h2>
            <p class="section-note">Kelas Bimbel Haliza tersedia untuk Balita dan PAUD, Sekolah Dasar, serta SMP.</p>

            <div class="level-grid">
                <article class="level-card accent-coral">
                    <h3>Balita &amp; PAUD</h3>
                    <p class="level-age">Usia 3–6 tahun</p>
                    <p>Mengenal huruf, angka, dan warna lewat bermain dan bercerita.</p>
                </article>
                <article class="level-card accent-yellow">
                    <h3>Sekolah Dasar</h3>
                    <p class="level-age">Kelas 1–6</p>
                    <p>Bantuan PR harian, Matematika, IPA, Bahasa Indonesia, dan Bahasa Inggris.</p>
                </article>
                <article class="level-card accent-mint">
                    <h3>SMP</h3>
                    <p class="level-age">Kelas 7–9</p>
                    <p>Penguatan konsep, latihan soal HOTS, tryout rutin, dan persiapan olimpiade.</p>
                </article>
            </div>
        </section>

        <section id="murid-berprestasi" class="section" aria-labelledby="prestasi-heading">
            <h2 id="prestasi-heading">Murid Berprestasi</h2>
            <p class="section-note">Jumlah murid yang meraih nilai rata-rata minimal {{ $batasPrestasi }} di setiap jenjang.</p>
            <dl class="level-grid">
                @foreach ($jenjang as $kode => $label)
                    <div class="level-card">
                        <dt>{{ $label }}</dt>
                        <dd>{{ $prestasi->get($kode, 0) }} murid</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section id="promo" class="section" aria-labelledby="promo-heading">
            <h2 class="section-head" id="promo-heading">Promo bulan ini</h2>
            <div class="promo-grid">
                @foreach ($promos as $promo)
                    <figure class="promo-card promo-media">
                        <img src="{{ asset('img/' . $promo) }}" alt="Promo {{ $loop->iteration }}" width="1920" height="1080" loading="lazy">
                    </figure>
                @endforeach
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <strong>Bimbel Haliza</strong> · Belajar ceria untuk Balita, PAUD, SD, dan SMP
    </footer>
@endsection

