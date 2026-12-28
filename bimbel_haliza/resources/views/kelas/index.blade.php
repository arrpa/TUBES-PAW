@extends('layouts.app')

@section('title', 'Kelas')
@section('body-class', 'body-dashboard')

@section('content')
    @include('partials.navbar')
    <main class="page">
        <header class="page-head">
            <div>
                <span class="eyebrow">Bimbel Haliza</span>
                <h1>Kelas</h1>
                <p>{{ $isStudent ? 'Lihat daftar murid di jenjang Anda dan rekap kehadiran Anda.' : 'Buka jenjang untuk melihat daftar murid dan mencatat absensi.' }}</p>
            </div>
        </header>

        @include('murid._messages')

        <section class="class-level-grid" aria-label="Pilihan jenjang kelas">
            @forelse ($jenjangOptions as $key => $label)
                <a class="class-level-card class-level-{{ $key }}" href="{{ route('kelas.show', $key) }}">
                    <span class="class-level-mark" aria-hidden="true">{{ strtoupper($key) }}</span>
                    <span>
                        <strong>{{ $label }}</strong>
                        <small>{{ $jumlahMurid[$key] ?? 0 }} murid terdaftar</small>
                    </span>
                    <span class="class-level-arrow" aria-hidden="true">&rarr;</span>
                </a>
            @empty
                <p class="card class-empty">Akun Anda belum memiliki profil murid dengan jenjang. Hubungi guru atau pemilik untuk melengkapi Data Murid.</p>
            @endforelse
        </section>
    </main>
@endsection
