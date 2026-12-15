@extends('layouts.app')

@section('title', 'Rapor Murid')
@section('body-class', 'body-dashboard')

@section('content')
    @include('partials.navbar')

    <main class="page report-page">
        <header class="page-head print-hidden">
            <div>
                @if ($canManage)
                    <a class="back-link" href="{{ route('murid.index') }}">← Kembali ke data murid</a>
                @else
                    <span class="eyebrow">Rapor pribadi</span>
                @endif
                <h1>Rapor {{ $murid->nama }}</h1>
                <p>{{ $murid->jenjang_label }}{{ $murid->user ? ' · Akun '.$murid->user->username : '' }}</p>
            </div>
            <div class="report-actions">
                @if ($canManage)
                    <a href="{{ route('murid.edit', $murid) }}" class="btn btn-outline">Edit profil</a>
                    <a href="{{ route('murid.export', $murid) }}" class="btn btn-outline">Export CSV</a>
                @else
                    <a href="{{ route('murid.rapor-saya.export') }}" class="btn btn-outline">Export CSV</a>
                @endif
                <button type="button" class="btn btn-primary" onclick="window.print()">Cetak rapor</button>
            </div>
        </header>

        @if ($canManage)
            @include('murid._messages')
        @endif

        <section class="report-heading">
            <div>
                <span class="eyebrow">Bimbel Haliza · Rapor belajar</span>
                <h2>{{ $murid->nama }}</h2>
                <p>{{ $murid->jenjang_label }} · Dicetak {{ now()->format('d/m/Y') }}</p>
            </div>
            <span class="performance-badge performance-{{ str($murid->status_performa)->slug() }}">
                {{ $murid->status_performa }}
            </span>
        </section>

        <section class="report-stats" aria-label="Ringkasan rapor">
            <article class="report-stat">
                <small>Rata-rata nilai</small>
                <strong>{{ $murid->rata_rata_nilai === null ? '—' : number_format($murid->rata_rata_nilai, 2, ',', '.') }}</strong>
                <span>/ 100</span>
            </article>
            <article class="report-stat">
                <small>Nilai tertinggi</small>
                <strong>{{ $murid->nilai_tertinggi === null ? '—' : number_format($murid->nilai_tertinggi, 2, ',', '.') }}</strong>
                <span>/ 100</span>
            </article>
            <article class="report-stat">
                <small>Total penilaian</small>
                <strong>{{ $murid->nilai->count() }}</strong>
                <span>penilaian</span>
            </article>
            <article class="report-stat">
                <small>Predikat</small>
                <strong>{{ $murid->predikat ?? '—' }}</strong>
                <span>{{ $murid->user ? ($murid->user->status_pembayaran === 'lunas' ? 'Pembayaran lunas' : 'Belum lunas') : 'Tanpa akun tertaut' }}</span>
            </article>
        </section>

        @if ($canManage)
            <section class="card print-hidden" aria-labelledby="tambah-nilai-heading">
                <h2 id="tambah-nilai-heading">Tambah penilaian</h2>
                <form action="{{ route('murid.nilai.store', $murid) }}" method="POST" class="grade-form">
                    @csrf
                    <label class="field">
                        <span>Mata pelajaran</span>
                        <input type="text" name="mata_pelajaran" class="ctrl" value="{{ old('mata_pelajaran') }}" maxlength="100" required>
                    </label>
                    <label class="field">
                        <span>Kategori</span>
                        <select name="kategori" class="ctrl" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($kategoriOptions as $key => $label)
                                <option value="{{ $key }}" @selected(old('kategori') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="field">
                        <span>Skor (0–100)</span>
                        <input type="number" name="skor" class="ctrl" value="{{ old('skor') }}" min="0" max="100" step="0.01" required>
                    </label>
                    <label class="field">
                        <span>Tanggal penilaian</span>
                        <input type="date" name="tanggal_penilaian" class="ctrl" value="{{ old('tanggal_penilaian', now()->format('Y-m-d')) }}" required>
                    </label>
                    <label class="field field-full">
                        <span>Catatan guru (opsional)</span>
                        <textarea name="catatan" class="ctrl" rows="3" maxlength="2000">{{ old('catatan') }}</textarea>
                    </label>
                    <div class="grade-form-submit">
                        <button type="submit" class="btn btn-primary">Simpan penilaian</button>
                    </div>
                </form>
            </section>
        @endif

        <section class="card" aria-labelledby="riwayat-heading">
            <div class="section-head">
                <h2 id="riwayat-heading">Riwayat nilai</h2>
                <span class="count">{{ $murid->nilai->count() }} penilaian</span>
            </div>
            <div class="table-wrap">
                <table class="user-table report-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Mata pelajaran</th>
                            <th>Kategori</th>
                            <th>Skor</th>
                            <th>Catatan guru</th>
                            <th>Penilai</th>
                            @if ($canManage)
                                <th class="print-hidden">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($murid->nilai as $nilai)
                            <tr>
                                <td>{{ $nilai->tanggal_penilaian->format('d/m/Y') }}</td>
                                <td><strong>{{ $nilai->mata_pelajaran }}</strong></td>
                                <td>{{ $kategoriOptions[$nilai->kategori] ?? ucfirst($nilai->kategori) }}</td>
                                <td><span class="score-pill">{{ number_format((float) $nilai->skor, 2, ',', '.') }}</span></td>
                                <td class="teacher-note">{{ $nilai->catatan ?: '—' }}</td>
                                <td>{{ $nilai->guru?->name ?? '—' }}</td>
                                @if ($canManage)
                                    <td class="print-hidden">
                                        <details class="grade-edit">
                                            <summary class="btn-mini">Edit</summary>
                                            <form action="{{ route('murid.nilai.update', [$murid, $nilai]) }}" method="POST" class="grade-edit-form">
                                                @csrf
                                                @method('PUT')
                                                <label class="field">
                                                    <span>Mata pelajaran</span>
                                                    <input type="text" name="mata_pelajaran" class="ctrl" value="{{ $nilai->mata_pelajaran }}" maxlength="100" required>
                                                </label>
                                                <label class="field">
                                                    <span>Kategori</span>
                                                    <select name="kategori" class="ctrl" required>
                                                        @foreach ($kategoriOptions as $key => $label)
                                                            <option value="{{ $key }}" @selected($nilai->kategori === $key)>{{ $label }}</option>
                                                        @endforeach
                                                    </select>
                                                </label>
                                                <label class="field">
                                                    <span>Skor</span>
                                                    <input type="number" name="skor" class="ctrl" value="{{ $nilai->skor }}" min="0" max="100" step="0.01" required>
                                                </label>
                                                <label class="field">
                                                    <span>Tanggal</span>
                                                    <input type="date" name="tanggal_penilaian" class="ctrl" value="{{ $nilai->tanggal_penilaian->format('Y-m-d') }}" required>
                                                </label>
                                                <label class="field field-full">
                                                    <span>Catatan</span>
                                                    <textarea name="catatan" class="ctrl" rows="2" maxlength="2000">{{ $nilai->catatan }}</textarea>
                                                </label>
                                                <button type="submit" class="btn-mini btn-mini-save">Simpan</button>
                                            </form>
                                        </details>
                                        <form action="{{ route('murid.nilai.destroy', [$murid, $nilai]) }}" method="POST"
                                              onsubmit="return confirm('Hapus penilaian ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-mini btn-mini-danger">Hapus</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $canManage ? 7 : 6 }}">
                                    <div class="empty-inline">Belum ada riwayat penilaian untuk murid ini.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <p class="report-footnote">Rapor ini memuat nilai dan catatan yang dicatat oleh guru Bimbel Haliza.</p>
    </main>
@endsection
