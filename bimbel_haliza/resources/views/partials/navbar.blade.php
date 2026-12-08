<header class="navbar">
    <a class="brand" href="{{ route('dashboard') }}">
        <span class="brand-mark" aria-hidden="true"></span>
        Bimbel Haliza
    </a>

    <nav class="nav-links" aria-label="Menu utama">
        <a href="{{ route('dashboard') }}" class="active" aria-current="page">Beranda</a>
        <a href="#">Kelas</a>
        <a href="#">Jadwal</a>
        <a href="#">Materi</a>
    </nav>

    <div class="nav-user">
        <span>{{ auth()->user()->name }}</span>
        <span class="nav-role">{{ ucfirst(auth()->user()->role) }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-outline">Keluar</button>
        </form>
    </div>
</header>