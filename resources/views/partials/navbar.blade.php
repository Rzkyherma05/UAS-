<nav class="navbar navbar-dark bg-success sticky-top shadow-sm">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            {{-- Tombol buka sidebar (hanya tampil di layar kecil) --}}
            <button class="btn btn-outline-light btn-sm d-lg-none me-2" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#menuSamping" aria-label="Buka menu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <a class="navbar-brand fw-semibold" href="{{ url('/beranda') }}">
                <i class="bi bi-basket2-fill me-1"></i> SiPanen
                <small class="d-none d-md-inline fw-normal opacity-75">| Distribusi Hasil Panen</small>
            </a>
        </div>

        <div class="dropdown">
            <button class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle me-1"></i>
                {{ auth()->user()->name }}
                <span class="badge text-bg-light text-capitalize ms-1">{{ auth()->user()->role }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    {{-- Logout lewat Axios: POST /api/logout lalu pindah ke halaman login --}}
                    <button type="button" class="dropdown-item text-danger" onclick="SiPanen.logout()">
                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>
