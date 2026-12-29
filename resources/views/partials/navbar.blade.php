@php $roleUser = $roleUser ?? (auth()->user()->role ?? 'petugas'); @endphp
<header class="topbar" aria-label="Navigasi atas">
  <div class="topbar-crumb">
    <a href="{{ route('beranda') }}">SiPanen</a>
    <span aria-hidden="true">/</span>
    <strong>@yield('title', 'Beranda')</strong>
  </div>
  <div class="topbar-user">
    <span class="topbar-dot {{ $roleUser === 'pimpinan' ? 'pimpinan' : '' }}" aria-hidden="true"></span>
    <span class="topbar-name">{{ auth()->user()->name ?? '-' }}</span>
    <span class="topbar-role">{{ $roleUser === 'pimpinan' ? 'Pimpinan' : 'Petugas' }}</span>
  </div>
</header>
