@extends('layouts.app')

@section('title', 'Data Murid')
@section('body-class', 'body-dashboard')

@section('content')
    @include('partials.navbar')

    <main class="page">
        <header class="page-head">
            <div>
                <span class="eyebrow">Guru &amp; pemilik</span>
                <h1>Data Murid</h1>
                <p>Kelola profil murid, pantau pembayaran, dan lihat perkembangan nilai.</p>
            </div>
            <a href="{{ route('murid.create') }}" class="btn btn-primary">+ Tambah murid</a>
        </header>

        @include('murid._messages')

        <section class="card" aria-label="Cari dan filter murid">
            <form action="{{ route('murid.index') }}" method="GET" class="student-filters">
                <input type="search" name="search" class="ctrl" placeholder="Cari nama murid"
                       value="{{ $filters['search'] ?? '' }}" aria-label="Cari nama murid">
                <select name="jenjang" class="ctrl" aria-label="Filter jenjang">
                    <option value="">Semua jenjang</option>
                    @foreach ($jenjangOptions as $key => $label)
                        <option value="{{ $key }}" @selected(($filters['jenjang'] ?? '') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="performa" class="ctrl" aria-label="Filter status performa">
                    <option value="">Semua performa</option>
                    <option value="berprestasi" @selected(($filters['performa'] ?? '') === 'berprestasi')>Berprestasi</option>
                    <option value="aman" @selected(($filters['performa'] ?? '') === 'aman')>Aman</option>
                    <option value="perlu-perhatian" @selected(($filters['performa'] ?? '') === 'perlu-perhatian')>Perlu Perhatian</option>
                    <option value="belum-dinilai" @selected(($filters['performa'] ?? '') === 'belum-dinilai')>Belum Dinilai</option>
                </select>
                <button type="submit" class="btn btn-primary">Terapkan</button>
                <a href="{{ route('murid.index') }}" class="btn btn-outline">Reset</a>
            </form>
        </section>

        <section class="card" aria-labelledby="daftar-murid-heading">
            <h2 id="daftar-murid-heading">Daftar murid <span class="count">{{ $murids->total() }} murid</span></h2>
            <div class="table-wrap">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Jenjang</th>
                            <th>Pembayaran</th>
                            <th>Rata-rata</th>
                            <th>Performa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($murids as $murid)
                            @php($performanceClass = 'performance-'.str($murid->status_performa)->slug())
                            <tr>
                                <td>
                                    <a class="student-name" href="{{ route('murid.show', $murid) }}">{{ $murid->nama }}</a>
                                </td>
                                <td><span class="chip chip-{{ $murid->jenjang }}">{{ $murid->jenjang_label }}</span></td>
                                <td>
                                    @if ($murid->user)
                                        <span class="status {{ $murid->user->status_pembayaran === 'lunas' ? 'status-lunas' : 'status-belum' }}">
                                            {{ $murid->user->status_pembayaran === 'lunas' ? 'Lunas' : 'Belum lunas' }}
                                        </span>
                                    @else
                                        <span class="dash">Tidak ditautkan</span>
                                    @endif
                                </td>
                                <td>{{ $murid->rata_rata_nilai === null ? '—' : number_format($murid->rata_rata_nilai, 2, ',', '.').' / 100' }}</td>
                                <td>
                                    <span class="performance-badge {{ $performanceClass }}">{{ $murid->status_performa }}</span>
                                    @if ($murid->predikat)
                                        <small class="grade-label">Predikat {{ $murid->predikat }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('murid.show', $murid) }}" class="btn-mini">Rapor</a>
                                        <a href="{{ route('murid.edit', $murid) }}" class="btn-mini">Edit</a>
                                        <form action="{{ route('murid.destroy', $murid) }}" method="POST"
                                              onsubmit="return confirm('Hapus data murid ini beserta seluruh nilai?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-mini btn-mini-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-inline">Tidak ada murid yang sesuai dengan pencarian atau filter ini.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $murids->links() }}</div>
        </section>
    </main>
@endsection
