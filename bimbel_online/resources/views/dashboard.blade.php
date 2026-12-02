@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @include('partials.navbar')

    <main class="page">
        <header class="page-head">
            <h1>Halo, {{ session('user.name') }}</h1>
            <p>Promo yang sedang berjalan di Bimbel Online.</p>
        </header>

        <section class="promo-grid" aria-label="Promo">
            @foreach ($promos as $promo)
                <figure class="promo">
                    <img src="{{ asset('images/' . $promo['file']) }}" alt="{{ $promo['alt'] }}">
                </figure>
            @endforeach
        </section>
    </main>
@endsection