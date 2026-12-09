<header class="navbar">
    <div class="navbar-inner">
        @include('partials.brand', ['href' => route('dashboard')])

        <nav class="nav-links" aria-label="Menu utama">
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
               @if (request()->routeIs('dashboard')) aria-current="page" @endif>Beranda</a>
            <a href="{{ route('dashboard') }}#jenjang">Kelas</a>
<<<<<<< HEAD
            @if (Route::has('schedules.index'))
                <a href="{{ route('schedules.index') }}"
                   class="{{ request()->routeIs('schedules.*') ? 'active' : '' }}"
                   @if (request()->routeIs('schedules.*')) aria-current="page" @endif>Jadwal</a>
            @endif
=======
>>>>>>> 3122256c15bb08543f572c99f9abdf87424c43e9
            <a href="{{ route('dashboard') }}#promo">Promo</a>
            @if (auth()->user()->role === 'pemilik')
                <a href="{{ route('users.index') }}"
                   class="{{ request()->routeIs('users.*') ? 'active' : '' }}"
                   @if (request()->routeIs('users.*')) aria-current="page" @endif>Data Pengguna</a>
            @endif
        </nav>

        <div class="nav-user">
            <span class="role-chip role-{{ auth()->user()->role }}">{{ ucfirst(auth()->user()->role) }}</span>
<<<<<<< HEAD
=======
            <a href="{{ route('schedules.index') }}"
               class="{{ request()->routeIs('schedules.*') ? 'active' : '' }}"
               @if (request()->routeIs('schedules.*')) aria-current="page" @endif>Jadwal</a>
            <a href="{{ route('dashboard') }}#promo">Promo</a>
        </nav>

        <div class="nav-user">
            <span class="role-chip role-{{ auth()->user()->role }}">{{ auth()->user()->role_label }}</span>
>>>>>>> 3122256c15bb08543f572c99f9abdf87424c43e9
            <span class="user-avatar" aria-hidden="true">{{ strtoupper(mb_substr(auth()->user()->name ?? 'S', 0, 1)) }}</span>
            <span class="user-name">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Keluar</button>
            </form>
        </div>
    </div>
</header>