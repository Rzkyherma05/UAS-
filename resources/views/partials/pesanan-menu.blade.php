
@php
    $pesananAktif = request()->routeIs('pesanan.*');
@endphp

<div class="nav-group">
    <button
        type="button"
        class="nav-link nav-group-title {{ $pesananAktif ? 'active' : '' }}"
        id="toggle-pesanan"
        aria-expanded="{{ $pesananAktif ? 'true' : 'false' }}"
    >
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="9" cy="20" r="1"/>
            <circle cx="19" cy="20" r="1"/>
            <path d="M2 3h2l2.2 12.2a2 2 0 0 0 2 1.8h9.6a2 2 0 0 0 2-1.6L21 8H5"/>
        </svg>

        <span>Pesanan</span>

        <span class="nav-chevron">⌄</span>
    </button>

    <div
        class="nav-submenu"
        id="submenu-pesanan"
        style="{{ $pesananAktif ? '' : 'display:none;' }}"
    >
        <a class="nav-sublink {{ request()->routeIs('pesanan.tambah') ? 'active' : '' }}"
           href="{{ route('pesanan.tambah') }}">
            Buat Pesanan
        </a>

        <a class="nav-sublink {{ request()->routeIs('pesanan.daftar') ? 'active' : '' }}"
           href="{{ route('pesanan.daftar') }}">
            Daftar Pesanan
        </a>

        <a class="nav-sublink {{ request()->routeIs('pesanan.berjalan') ? 'active' : '' }}"
           href="{{ route('pesanan.berjalan') }}">
            Pesanan Berjalan
        </a>

        <a class="nav-sublink {{ request()->routeIs('pesanan.selesai') ? 'active' : '' }}"
           href="{{ route('pesanan.selesai') }}">
            Pesanan Selesai
        </a>

        <a class="nav-sublink {{ request()->routeIs('pesanan.dibatalkan') ? 'active' : '' }}"
           href="{{ route('pesanan.dibatalkan') }}">
            Pesanan Dibatalkan
        </a>

        <a class="nav-sublink {{ request()->routeIs('pesanan.cari') ? 'active' : '' }}"
           href="{{ route('pesanan.cari') }}">
            Cari Pesanan
        </a>
    </div>
</div>

<style>
.nav-group {
    margin: 0;
    width: 100%;
}

/* Tombol utama Pesanan */
.nav-group-title {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    padding: 14px 16px;
    border: none;
    border-radius: 12px;
    background: transparent;
    color: #E5D7C4;
    cursor: pointer;
    text-align: left;
    font: inherit;
}

/* Ikon Pesanan */
.nav-group-title svg {
    width: 20px;
    height: 20px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
}

/* Tulisan Pesanan */
.nav-group-title span:nth-child(2) {
    flex: 1;
}

/* Warna cokelat ketika Pesanan aktif */
.nav-group-title.active {
    background: #8B4513 !important;
    color: #FFF9ED !important;
}

/* Panah submenu */
.nav-chevron {
    margin-left: auto;
    transition: transform .2s;
}

/* Submenu */
.nav-submenu {
    display: flex;
    flex-direction: column;
    gap: 3px;
    margin: 5px 0 8px 27px;
    padding-left: 12px;
    border-left: 1px solid #E5D7C455;
}

/* Tulisan submenu */
.nav-sublink {
    display: block;
    padding: 9px 13px;
    border-radius: 8px;
    color: #E5D7C4;
    background: transparent;
    text-decoration: none;
    font-size: 13px;
}

/* Ketika submenu dipilih */
.nav-sublink.active {
    background: #8B4513;
    color: #FFF9ED;
    font-weight: 600;
}

.nav-sublink:hover {
    background: #ffffff14;
}

/* Samakan posisi Pesanan dengan menu sidebar lainnya */
.nav-links .nav-group {
    width: 100%;
    margin: 0;
    padding: 0;
}

.nav-links .nav-group > .nav-group-title {
    display: flex;
    align-items: center;
    box-sizing: border-box;
    width: 100%;
    min-height: 46px;
    margin: 0;
    padding: 12px 16px !important;
    border-radius: 12px;
    gap: 12px;
    justify-content: flex-start;
}

/* Ikon Pesanan */
.nav-group-title svg {
    width: 20px;
    height: 20px;
    flex-shrink: 0;
}

/* Tulisan Pesanan */
.nav-group-title span:nth-child(2) {
    flex: 1;
    text-align: left;
}

/* Panah di sebelah kanan */
.nav-group-title .nav-chevron {
    margin-left: auto;
}
/* Menyamakan posisi menu Pesanan */
.nav-links .nav-group {
    width: 100%;
    margin: 0;
    padding: 0;
}

/* Tombol utama Pesanan */
.nav-links .nav-group > .nav-group-title {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    width: 100% !important;
    min-height: 37px;
    padding: 9px 12px !important;
    margin: 0 !important;
    border: none;
    border-radius: 10px;
    background: transparent;
    color: #E5D7C4;
    font-family: system-ui;
    font-size: 14px;
    font-weight: 400;
    box-sizing: border-box;
}

/* Ikon Pesanan */
.nav-group-title svg {
    width: 17px !important;
    height: 17px !important;
    flex: none;
}

/* Tulisan Pesanan */
.nav-group-title span:nth-child(2) {
    flex: 1;
    text-align: left;
}

/* Warna aktif */
.nav-group-title.active {
    background: #8B4513 !important;
    color: #FFF9ED !important;
    font-weight: 600;
}

/* Panah */
.nav-group-title .nav-chevron {
    margin-left: auto;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('toggle-pesanan');
    const submenu = document.getElementById('submenu-pesanan');

    if (!toggle || !submenu) return;

   toggle.addEventListener('click', function () {
    const isOpen = toggle.getAttribute('aria-expanded') === 'true';

    // Hilangkan warna aktif dari menu lain
    document.querySelectorAll('.nav-links > .nav-link').forEach(menu => {
        menu.classList.remove('active');
    });

    // Aktifkan menu Pesanan
    toggle.classList.add('active');

    // Buka atau tutup submenu
    toggle.setAttribute('aria-expanded', !isOpen);
    submenu.style.display = isOpen ? 'none' : 'flex';
});
});
</script>
