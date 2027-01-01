@php
    $pesananAktif = request()->routeIs('pesanan.*');
    $menuPesanan = [
        'pesanan.tambah'     => 'Buat Pesanan',
        'pesanan.daftar'     => 'Daftar Pesanan',
        'pesanan.berjalan'   => 'Pesanan Berjalan',
        'pesanan.selesai'    => 'Pesanan Selesai',
        'pesanan.dibatalkan' => 'Pesanan Dibatalkan',
        'pesanan.cari'       => 'Cari Pesanan',
    ];
@endphp

<div class="nav-group">
    <button type="button" id="toggle-pesanan"
        class="nav-link nav-group-title {{ $pesananAktif ? 'active' : '' }}"
        aria-expanded="{{ $pesananAktif ? 'true' : 'false' }}"
        onclick="this.setAttribute('aria-expanded', this.nextElementSibling.classList.toggle('buka'))">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="9" cy="20" r="1"/>
            <circle cx="19" cy="20" r="1"/>
            <path d="M2 3h2l2.2 12.2a2 2 0 0 0 2 1.8h9.6a2 2 0 0 0 2-1.6L21 8H5"/>
        </svg>
        <span>Pesanan</span>
        <span class="nav-chevron">⌄</span>
    </button>

    <div class="nav-submenu {{ $pesananAktif ? 'buka' : '' }}" id="submenu-pesanan">
        @foreach ($menuPesanan as $route => $nama)
            <a class="nav-sublink {{ request()->routeIs($route) ? 'active' : '' }}" href="{{ route($route) }}">{{ $nama }}</a>
        @endforeach
    </div>
</div>

<style>
.nav-group { width: 100%; }
.nav-links .nav-group > .nav-group-title {
    width: 100%; border: 0; background: transparent; cursor: pointer;
    font-family: system-ui; text-align: left;
}
.nav-links .nav-group > .nav-group-title.active { background: #8B4513; color: #FFF9ED; font-weight: 600; }
.nav-chevron { margin-left: auto; transition: transform .4s; }
#toggle-pesanan[aria-expanded="true"] .nav-chevron { transform: rotate(180deg); }

/* Tertutup */
.nav-submenu {
    display: flex; flex-direction: column; flex-shrink: 0; gap: 3px;
    margin: 0 0 0 27px; padding-left: 12px; border-left: 1px solid #E5D7C455;
    max-height: 0; overflow: hidden; opacity: 0; visibility: hidden;
    transition: max-height .4s ease, opacity .3s, margin .4s, visibility .4s;
}
/* Terbuka */
.nav-submenu.buka { max-height: 320px; margin-top: 5px; margin-bottom: 8px; opacity: 1; visibility: visible; }

.nav-sublink { display: block; padding: 9px 13px; border-radius: 8px; color: #E5D7C4; text-decoration: none; font-size: 13px; }
.nav-sublink:hover { background: #ffffff14; }
.nav-sublink.active { background: #8B4513; color: #FFF9ED; font-weight: 600; }

@media (prefers-reduced-motion: reduce) { .nav-submenu, .nav-chevron { transition: none; } }
</style>
