@extends('layouts.app')

@section('title', 'Edit Jadwal')
@section('body-class', 'body-dashboard')

@section('content')
    @include('partials.navbar')

    <main class="page">
        <div class="page-head">
            <div>
                <a href="{{ route('schedules.index') }}" class="back-link">&larr; Kembali ke jadwal</a>
                <h1>Edit Jadwal</h1>
                <p>Perbarui jadwal {{ $schedule->subject }} ({{ $schedule->day_label }}).</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert" role="alert">Periksa kembali data jadwal yang diisi.</div>
        @endif

        @include('schedules._form', [
            'action' => route('schedules.update', $schedule),
            'method' => 'PUT',
            'schedule' => $schedule,
        ])
    </main>
@endsection