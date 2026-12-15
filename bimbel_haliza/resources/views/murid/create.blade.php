@extends('layouts.app')

@section('title', 'Tambah Murid')
@section('body-class', 'body-dashboard')

@section('content')
    @include('partials.navbar')

    <main class="page">
        <header class="page-head">
            <div>
                <a class="back-link" href="{{ route('murid.index') }}">← Kembali ke data murid</a>
                <span class="eyebrow">Data murid</span>
                <h1>Tambah Murid</h1>
                <p>Tambahkan profil dan, bila ada, tautkan ke akun murid untuk menampilkan status pembayaran.</p>
            </div>
        </header>

        @include('murid._messages')
        @include('murid._form')
    </main>
@endsection
