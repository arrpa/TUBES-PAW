@extends('layouts.app')

@section('title', 'Absensi '.\App\Models\Murid::JENJANG[$jenjang])
@section('body-class', 'body-dashboard')

@section('content')
    @include('partials.navbar')
    <main class="page">
        <header class="page-head">
            <div>
                <a class="back-link" href="{{ route('kelas.index') }}">&larr; Semua jenjang</a>
                <span class="eyebrow">Daftar kelas</span>
                <h1>{{ \App\Models\Murid::JENJANG[$jenjang] }}</h1>
                <p>{{ $murids->count() }} murid dalam jenjang ini.</p>
            </div>
        </header>
        @include('murid._messages')

        <section class="card" aria-labelledby="attendance-heading">
            <div class="section-head">
                <div>
                    <h2 id="attendance-heading">Daftar murid &amp; absensi</h2>
                    <p class="section-note">Pilih status murid untuk tanggal yang ditampilkan.</p>
                </div>
                <form method="GET" action="{{ route('kelas.show', $jenjang) }}" class="date-filter">
                    <label class="field">Tanggal
                        <input class="ctrl" type="date" name="tanggal" value="{{ $tanggal }}" required>
                    </label>
                    <button class="btn btn-outline" type="submit">Tampilkan</button>
                </form>
            </div>
            @if ($murids->isEmpty())
                <div class="empty-inline">Belum ada data murid pada jenjang ini.</div>
            @else
                <form method="POST" action="{{ route('kelas.absensi.store', $jenjang) }}">
                    @csrf
                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                    <div class="table-wrap">
                        <table class="user-table">
                            <thead><tr><th scope="col">Nama murid</th><th scope="col">Status kehadiran</th></tr></thead>
                            <tbody>
                                @foreach ($murids as $murid)
                                    <tr>
                                        <td><strong>{{ $murid->nama }}</strong></td>
                                        <td>
                                            <select class="ctrl attendance-select" name="attendance[{{ $murid->id }}]" aria-label="Status kehadiran {{ $murid->nama }}">
                                                <option value="">Belum diisi</option>
                                                @foreach (\App\Models\Absensi::STATUS as $status => $label)
                                                    <option value="{{ $status }}" @selected(old('attendance.'.$murid->id, $attendance[$murid->id] ?? '') === $status)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="form-actions">
                        <button class="btn btn-primary" type="submit">Simpan absensi</button>
                    </div>
                </form>
            @endif
        </section>
    </main>
@endsection
