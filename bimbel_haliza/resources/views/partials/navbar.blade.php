<header class="navbar">
    <div class="navbar-inner">
        @include('partials.brand', ['href' => route('dashboard')])

        <nav class="nav-links" aria-label="Menu utama">
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
               @if (request()->routeIs('dashboard')) aria-current="page" @endif>Beranda</a>
            <a href="{{ route('schedules.index') }}"
               class="{{ request()->routeIs('schedules.*') ? 'active' : '' }}"
                @if (request()->routeIs('schedules.*')) aria-current="page" @endif>Jadwal</a>
            <a href="{{ route('kelas.index') }}"
               class="{{ request()->routeIs('kelas.*') ? 'active' : '' }}"
               @if (request()->routeIs('kelas.*')) aria-current="page" @endif>Kelas</a>
            @if (in_array(auth()->user()->role, ['guru', 'pemilik'], true))
                <a href="{{ route('murid.index') }}"
                   class="{{ request()->routeIs('murid.*') ? 'active' : '' }}"
                   @if (request()->routeIs('murid.*')) aria-current="page" @endif>Murid</a>
            @elseif (auth()->user()->role === 'murid')
                <a href="{{ route('murid.rapor-saya') }}"
                   class="{{ request()->routeIs('murid.rapor-saya*') ? 'active' : '' }}"
                   @if (request()->routeIs('murid.rapor-saya*')) aria-current="page" @endif>Rapor</a>
            @endif
            <a href="{{ route('dashboard') }}#jenjang">Program</a>
            <a href="{{ route('dashboard') }}#promo">Promo</a>
            @if (auth()->user()->role === 'pemilik')
                <a href="{{ route('users.index') }}"
                   class="{{ request()->routeIs('users.*') ? 'active' : '' }}"
                   @if (request()->routeIs('users.*')) aria-current="page" @endif>Data Pengguna</a>
            @endif
        </nav>

        <div class="nav-user">
            <span class="role-chip role-{{ auth()->user()->role }}">{{ auth()->user()->role_label }}</span>
            <span class="user-name">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Keluar</button>
            </form>
        </div>
    </div>
</header>
