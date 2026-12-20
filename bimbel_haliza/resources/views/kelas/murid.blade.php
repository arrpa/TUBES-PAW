@extends('layouts.app')

@section('title', 'Kelas Saya')
@section('body-class', 'body-dashboard')

@section('content')
    @include('partials.navbar')
    <main class="page">
        <header class="page-head">
            <div>
                <a class="back-link" href="{{ route('kelas.index') }}">&larr; Kelas</a>
                <span class="eyebrow">Daftar kelas</span>
                <h1>{{ \App\Models\Murid::JENJANG[$jenjang] }}</h1>
                <p>Daftar murid di jenjang Anda dan riwayat kehadiran Anda.</p>
            </div>
        </header>
        @include('murid._messages')

        <section class="card" aria-labelledby="student-list-heading">
            <h2 id="student-list-heading">Daftar murid <span class="count">{{ $murids->count() }} murid</span></h2>
            <div class="student-list-grid">
                @foreach ($murids as $murid)
                    <div class="student-list-item {{ $murid->id === $profile->id ? 'is-you' : '' }}">
                        <span class="student-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($murid->nama, 0, 1)) }}</span>
                        <span>
                            <strong>{{ $murid->nama }}</strong>
                            @if ($murid->id === $profile->id)<small>Akun saya</small>@endif
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="card" id="rekap" aria-labelledby="recap-heading">
            <h2 id="recap-heading">Rekap absensi saya</h2>
            <div class="table-wrap">
                <table class="user-table">
                    <thead><tr><th scope="col">Tanggal</th><th scope="col">Status</th></tr></thead>
                    <tbody>
                        @forelse ($recap as $entry)
                            <tr>
                                <td>{{ $entry->tanggal->format('d/m/Y') }}</td>
                                <td><span class="attendance-status status-{{ $entry->status }}">{{ \App\Models\Absensi::STATUS[$entry->status] }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="2"><div class="empty-inline">Belum ada rekap absensi.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($recap->hasPages())
                <nav class="pagination-wrap" aria-label="Halaman rekap absensi">
                    @if ($recap->previousPageUrl())
                        <a class="btn-mini" href="{{ $recap->previousPageUrl() }}">Sebelumnya</a>
                    @endif
                    <span>Halaman {{ $recap->currentPage() }}</span>
                    @if ($recap->nextPageUrl())
                        <a class="btn-mini" href="{{ $recap->nextPageUrl() }}">Berikutnya</a>
                    @endif
                </nav>
            @endif
        </section>
    </main>
@endsection
