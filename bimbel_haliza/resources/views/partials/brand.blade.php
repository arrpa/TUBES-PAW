<a class="brand" href="{{ $href ?? route('login') }}">
    <span class="brand-badge" aria-hidden="true">
        <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 4L21.6 12.1L30.4 13.1L23.8 19L25.7 27.6L18 23.1L10.3 27.6L12.2 19L5.6 13.1L14.4 12.1L18 4Z" fill="#11325E"/>
            <circle cx="15" cy="17" r="1.6" fill="#FFE75E"/>
            <circle cx="21" cy="17" r="1.6" fill="#FFE75E"/>
            <path d="M15 20.5C16.2 21.8 19.8 21.8 21 20.5" stroke="#FFE75E" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
    </span>
    <span class="brand-text">
        <strong>Bimbel Haliza</strong>
        <small>{{ $tagline ?? 'Balita, PAUD, SD, SMP' }}</small>
    </span>
</a>
