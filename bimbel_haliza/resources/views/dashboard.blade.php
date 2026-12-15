@extends('layouts.app')

@section('title', 'Beranda')
@section('body-class', 'body-dashboard')

@section('content')
    @include('partials.navbar')

    <main class="page">
        <section class="dash-hero" aria-label="Sambutan">
            <span class="side-sun" aria-hidden="true"></span>
            <h1>Halo, {{ auth()->user()->name }}! 🌟</h1>
            <p>Selamat datang di Bimbel Haliza. Pilih jenjang belajarmu dan cek promo bulan ini.</p>
            @if (auth()->user()->role === 'murid' && auth()->user()->murid)
                <span class="hero-chip">Jenjang: {{ auth()->user()->murid->jenjang_label }}</span>
            @endif
            <div class="hero-actions">
                <a href="#promo" class="btn btn-yellow">Lihat promo</a>
                <a href="#jenjang" class="btn btn-ghost">Pilih jenjang</a>
                @if (in_array(auth()->user()->role, ['guru', 'pemilik'], true))
                    <a href="{{ route('murid.index') }}" class="btn btn-ghost">Kelola murid</a>
                @elseif (auth()->user()->role === 'murid')
                    <a href="{{ route('murid.rapor-saya') }}" class="btn btn-ghost">Lihat rapor</a>
                @endif
            </div>
        </section>

        <section id="ringkasan" class="stats" aria-label="Ringkasan belajar">
            <div class="stat"><span class="stat-icon" aria-hidden="true">📘</span><div><small>Program</small><strong>12+ kelas</strong></div></div>
            <div class="stat"><span class="stat-icon" aria-hidden="true">⏰</span><div><small>Jadwal</small><strong>Senin – Sabtu</strong></div></div>
            <div class="stat"><span class="stat-icon" aria-hidden="true">⭐</span><div><small>Jenjang</small><strong>Balita – SMP</strong></div></div>
            <div class="stat"><span class="stat-icon" aria-hidden="true">🎁</span><div><small>Promo aktif</small><strong>{{ count($promos) }} penawaran</strong></div></div>
        </section>

        <section id="jenjang" class="section" aria-labelledby="jenjang-heading">
            <h2 id="jenjang-heading">Belajar sesuai usia</h2>

            <div class="level-grid">
                <article class="level-card accent-coral">
                    <span class="level-emoji" aria-hidden="true">🧸</span>
                    <h3>Balita &amp; PAUD</h3>
                    <p class="level-age">Usia 3–6 tahun</p>
                    <p>Mengenal huruf, angka, dan warna lewat bermain dan bercerita.</p>
                </article>
                <article class="level-card accent-yellow">
                    <span class="level-emoji" aria-hidden="true">🎒</span>
                    <h3>Sekolah Dasar</h3>
                    <p class="level-age">Kelas 1–6</p>
                    <p>Bantuan PR harian, Matematika, IPA, Bahasa Indonesia, dan Bahasa Inggris.</p>
                </article>
                <article class="level-card accent-mint">
                    <span class="level-emoji" aria-hidden="true">🚀</span>
                    <h3>SMP</h3>
                    <p class="level-age">Kelas 7–9</p>
                    <p>Penguatan konsep, latihan soal HOTS, tryout rutin, dan persiapan olimpiade.</p>
                </article>
            </div>
        </section>

        <section id="promo" class="section" aria-labelledby="promo-heading">
            <div class="section-head">
                <h2 id="promo-heading">Promo bulan ini</h2>
                <div class="filter-bar" aria-label="Filter promo berdasarkan jenjang">
                    <button type="button" class="filter-btn active" data-filter="all" aria-pressed="true">Semua</button>
                    <button type="button" class="filter-btn" data-filter="paud" aria-pressed="false">PAUD</button>
                    <button type="button" class="filter-btn" data-filter="sd" aria-pressed="false">SD</button>
                    <button type="button" class="filter-btn" data-filter="smp" aria-pressed="false">SMP</button>
                </div>
            </div>

            <div class="promo-grid">
                @foreach ($promos as $promo)
                    <article class="promo-card" data-level="{{ $promo['level'] ?? 'all' }}">
                        <figure class="promo-media">
                            <img src="{{ asset('img/' . $promo['file']) }}" alt="{{ $promo['alt'] }}" loading="lazy">
                        </figure>
                        <div class="promo-body">
                            <div class="promo-meta">
                                <small>{{ $promo['level_label'] ?? 'Semua Jenjang' }}</small>
                                @if (!empty($promo['badge']))
                                    <span class="promo-badge accent-{{ $promo['accent'] ?? 'blue' }}">{{ $promo['badge'] }}</span>
                                @endif
                            </div>
                            <h3>{{ $promo['title'] ?? $promo['alt'] }}</h3>
                            @if (!empty($promo['subtitle']))
                                <p>{{ $promo['subtitle'] }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <strong>Bimbel Haliza</strong> · Belajar ceria untuk Balita, PAUD, SD, dan SMP
    </footer>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.promo-card');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const filter = btn.dataset.filter;
            buttons.forEach(function (b) {
                b.classList.toggle('active', b === btn);
                b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
            });
            cards.forEach(function (card) {
                const level = card.dataset.level;
                card.hidden = !(filter === 'all' || level === filter || level === 'all');
            });
        });
    });
});
</script>
@endpush
