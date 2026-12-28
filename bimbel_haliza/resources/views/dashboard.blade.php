@extends('layouts.app')

@section('title', 'Beranda')
@section('body-class', 'body-dashboard')

@section('content')
    @include('partials.navbar')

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

        <section class="schedule-day" aria-labelledby="today-heading">
            <h2 id="today-heading">Kegiatan hari ini <span class="count">{{ $classes->count() }} kelas</span></h2>
            <p class="section-note">{{ $now->locale('id')->translatedFormat('l, j F Y') }}</p>
            @if ($classes->isEmpty())
                <div class="empty-state">
                    @if ($user->isMurid() && ! $user->murid?->jenjang)
                        <p>Jenjangmu belum terdaftar. Hubungi pemilik bimbel untuk melengkapinya.</p>
                    @elseif ($user->isMurid())
                        <p>Tidak ada kelas untukmu hari ini. Selamat beristirahat!</p>
                    @elseif ($user->isGuru())
                        <p>Tidak ada jadwal mengajar atas nama {{ $user->name }} hari ini.</p>
                        <p>Jika ada kelas yang belum muncul, periksa nama guru di <a class="back-link" href="{{ route('schedules.index') }}">jadwal lengkap</a>.</p>
                    @else
                        <p>Tidak ada kelas yang dijadwalkan hari ini.</p>
                    @endif
                </div>
            @else
                <div class="schedule-list">
                    @foreach ($classes as $class)
                        <article class="schedule-card">
                            <div class="schedule-time">
                                <strong>{{ $class->start_label }}</strong>
                                <span>sampai {{ $class->end_label }}</span>
                            </div>
                            <div class="schedule-info">
                                <h3>{{ $class->subject }}</h3>
                                <div class="schedule-meta">
                                    <span class="chip chip-{{ $class->level }}">{{ $class->level_label }}</span>
                                    @if ($class->teacher && ! $user->isGuru())
                                        <span>{{ $class->teacher }}</span>
                                    @endif
                                    @if ($class->room)
                                        <span>{{ $class->room }}</span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                @if ($now->format('H:i') >= $class->end_label)
                                    <span class="count">Selesai</span>
                                @elseif ($now->format('H:i') >= $class->start_label)
                                    <span class="status status-lunas">Sedang berlangsung</span>
                                @else
                                    <span class="chip chip-sd">Akan datang</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>

    <footer class="site-footer">
        <strong>Bimbel Haliza</strong> · Belajar ceria untuk Balita, PAUD, SD, dan SMP
    </footer>
@endsection
