@php $peranUser = $peranUser ?? session('sipanen_user.peran', 'petugas'); @endphp
<header class="topbar" aria-label="Navigasi atas">
  <div class="topbar-crumb">
    <a href="{{ route('beranda') }}">SiPanen</a>
    <span aria-hidden="true">/</span>
    <strong>@yield('title', 'Beranda')</strong>
  </div>
  <div class="topbar-user">
    <span class="topbar-dot {{ $peranUser === 'pemimpin' ? 'pemimpin' : '' }}" aria-hidden="true"></span>
    <span class="topbar-name">{{ session('sipanen_user.nama') }}</span>
    <span class="topbar-role">{{ $peranUser === 'pemimpin' ? 'Pemimpin' : 'Petugas' }}</span>
  </div>
</header>
