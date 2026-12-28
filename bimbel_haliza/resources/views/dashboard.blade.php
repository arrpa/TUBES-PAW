@extends('layouts.app')

@section('title', 'Beranda')
@section('body-class', 'body-dashboard')

@section('content')
    @include('partials.navbar')

    @php($user = auth()->user())

    <main class="page">
        <section class="dash-hero" aria-label="Sambutan">
            <h1>Halo, {{ $user->name }}</h1>
            @if ($user->role === 'guru')
                <p>Periksa jadwal mengajar dan catat perkembangan murid.</p>
            @elseif ($user->role === 'pemilik')
                <p>Kelola jadwal, pengguna, dan informasi bimbel dari satu tempat.</p>
            @else
                <p>Selamat datang kembali di Bimbel Haliza. Cek jadwal kelasmu hari ini.</p>
            @endif
            @if ($user->role === 'murid' && $user->murid)
                <span class="hero-chip">Jenjang: {{ $user->murid->jenjang_label }}</span>
            @endif
            <div class="hero-actions">
                <a href="{{ route('schedules.index') }}" class="btn btn-yellow">Lihat jadwal</a>
                @if (in_array($user->role, ['guru', 'pemilik'], true))
                    <a href="{{ route('murid.index') }}" class="btn btn-ghost">Kelola murid</a>
                @elseif ($user->role === 'murid')
                    <a href="{{ route('murid.rapor-saya') }}" class="btn btn-ghost">Lihat rapor</a>
                @endif
            </div>
        </section>

        <section id="jenjang" class="section" aria-labelledby="jenjang-heading">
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

        <section id="promo" class="section" aria-labelledby="promo-heading">
            <div class="section-head">
                <h2 id="promo-heading">Promo bulan ini</h2>
                @if (collect($promos)->contains(fn ($promo) => ($promo['level'] ?? 'all') !== 'all'))
                <div class="filter-bar" aria-label="Filter promo berdasarkan jenjang">
                    <button type="button" class="filter-btn active" data-filter="all" aria-pressed="true">Semua</button>
                    <button type="button" class="filter-btn" data-filter="paud" aria-pressed="false">PAUD</button>
                    <button type="button" class="filter-btn" data-filter="sd" aria-pressed="false">SD</button>
                    <button type="button" class="filter-btn" data-filter="smp" aria-pressed="false">SMP</button>
                </div>
                @endif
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
