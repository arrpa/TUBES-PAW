@extends('layouts.app')

@section('title', 'Edit Murid')
@section('body-class', 'body-dashboard')

@section('content')
    @include('partials.navbar')

    <main class="page">
        <header class="page-head">
            <div>
                <a class="back-link" href="{{ route('murid.show', $murid) }}">← Kembali ke rapor</a>
                <span class="eyebrow">Data murid</span>
                <h1>Edit Profil Murid</h1>
                <p>Perbarui nama, jenjang, atau akun yang ditautkan.</p>
            </div>
        </header>

        @include('murid._messages')
        @include('murid._form')
    </main>
@endsection
