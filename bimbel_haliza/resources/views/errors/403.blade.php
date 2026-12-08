@extends('layouts.app')

@section('title', 'Akses Ditolak')
@section('body-class', 'body-dashboard')

@section('content')
    @auth
        @include('partials.navbar')
    @endauth

    <main class="page">
        <div class="empty-state">
            <span class="eyebrow">403</span>
            <h2>Akses ditolak</h2>
            <p>Halaman ini hanya dapat diakses oleh guru dan pemilik bimbel. Akun murid hanya dapat melihat jadwal.</p>
            <a href="{{ auth()->check() ? route('schedules.index') : route('login') }}" class="btn btn-primary">
                {{ auth()->check() ? 'Kembali ke jadwal' : 'Masuk' }}
            </a>
        </div>
    </main>
@endsection