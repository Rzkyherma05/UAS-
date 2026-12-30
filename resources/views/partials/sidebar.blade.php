@php $roleUser = $roleUser ?? (auth()->user()->role ?? 'petugas'); @endphp
<aside>
  <button id="toggle-menu" aria-controls="menu"><svg viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7"/></svg></button>
  <nav id="menu">
    <a class="brand-side" href="{{ route('beranda') }}">
      <svg viewBox="0 0 24 24"><path d="M12 21v-7C5 14 3 10 3 6q9 0 9 8C12 6 16 3 22 3q0 11-10 11M6 21h12"/></svg>
      SiPanen
    </a>

    <div class="user-pill">
      <span>{{ $roleUser === 'pimpinan' ? 'Pimpinan' : 'Petugas' }}</span>
      <strong>{{ auth()->user()->name ?? '-' }}</strong>
    </div>

    <div class="nav-links">
      <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">
        <svg viewBox="0 0 24 24"><path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
        Beranda
      </a>
      @if($roleUser === 'petugas')
        <a class="nav-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}" href="{{ route('pesanan.tambah') }}">
          <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
          Tambah Pesanan
        </a>
        <a class="nav-link {{ request()->routeIs('kendaraan.*') ? 'active' : '' }}" href="{{ route('kendaraan.index') }}">
          <svg viewBox="0 0 24 24"><path d="M3 13l2-6h14l2 6M5 13h14v6H5zM7 19v2m10-2v2M7 13v-2m10 2v-2"/></svg>
          armada
          <a class="nav-link {{ request()->routeIs('armada.*') ? 'active' : '' }}" href="{{ route('armada.index') }}">
          <svg viewBox="0 0 24 24"><path d="M3 6h11v10H3zM14 10h4l3 3v3h-7M7 19a2 2 0 1 0 0-4 2 2 0 0 0 0 4M17 19a2 2 0 1 0 0-4 2 2 0 0 0 0 4"/></svg>
          Armada
          </a>  

          Kendaraan
        </a>
        <a class="nav-link {{ request()->routeIs('kendaraan.tersedia') ? 'active' : '' }}" href="{{ route('kendaraan.tersedia') }}">
          <svg viewBox="0 0 24 24"><path d="M5 12l4 4L19 6"/></svg>
          Ketersediaan Armada
        </a>
        <a class="nav-link {{ request()->routeIs('kurir.*') ? 'active' : '' }}" href="{{ route('kurir.index') }}">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
          Kurir
        </a>
      @endif
      <a class="nav-link {{ request()->routeIs('armada.*') ? 'active' : '' }}" href="{{ route('armada.index') }}">
        <svg viewBox="0 0 24 24"><path d="M3 16V7h11v9M14 10h4l3 3v3h-7M5 18a2 2 0 1 0 4 0a2 2 0 1 0 -4 0M16 18a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/></svg>
        Armada
      </a>
      <a class="nav-link {{ request()->routeIs('master.petani') ? 'active' : '' }}" href="{{ route('master.petani') }}">
        <svg viewBox="0 0 24 24"><path d="M12 21v-7C5 14 3 10 3 6q9 0 9 8C12 6 16 3 22 3q0 11-10 11"/></svg>
        Master Petani
      </a>
      <a class="nav-link {{ request()->routeIs('master.pengecer') ? 'active' : '' }}" href="{{ route('master.pengecer') }}">
        <svg viewBox="0 0 24 24"><path d="M4 9l1-5h14l1 5M5 9v10h14V9M9 19v-6h6v6"/></svg>
        Master Pengecer
      </a>
    </div>

    <button type="button" class="btn-logout" id="btn-logout" onclick="prosesLogout()">
      <svg viewBox="0 0 24 24" style="width:17px;height:17px;flex:none"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
      Keluar (Logout)
    </button>

    <div class="sawah">
<svg viewBox="0 0 280 320" role="img" aria-label="Sawah bertingkat saat senja">
<defs>
<linearGradient id="langit" x2="0" y2="1">
<stop stop-color="#354024"/><stop offset=".27" stop-color="#354024"/>
<stop offset="1" stop-color="#879163"/></linearGradient>
<radialGradient id="cahaya"><stop stop-color="#eddca3" stop-opacity=".32"/><stop offset="1" stop-color="#eddca3" stop-opacity="0"/></radialGradient>
<g id="daun" fill="currentColor">
 <path d="M-2 0Q-4-44-23-72Q-1-52 2 0M0 0Q8-58 28-62Q10-47 3 0M-1 0Q-7-30-31-39Q-7-35 3 0M1 0Q6-28 34-34Q11-24 4 0"/>
</g>
<g id="bulir" fill="currentColor">
 <path d="M0 0C3-4 6-4 9-4C7-1 4 1 0 0M2 1Q8 0 9 6Q4 6 2 1"/>
</g>
<g id="ujung">
 <path d="M0 0Q8-42 30-16" stroke="#b8ab6a" stroke-width="1.45"/>
 <use href="#bulir" transform="translate(7 -18) rotate(-28)"/>
 <use href="#bulir" transform="translate(14 -23) rotate(3)"/>
 <use href="#bulir" transform="translate(21 -23) rotate(33)"/>
 <use href="#bulir" transform="translate(27 -19) rotate(54)"/>
 <path fill="currentColor" d="M31-13Q36-11 34-4Q30-8 31-13"/>
</g>
</defs>
<path fill="url(#langit)" d="M0 0H280V205H0Z"/>
<circle cx="178" cy="133" r="88" fill="url(#cahaya)"/>
<circle cx="178" cy="133" r="14" fill="#e4d5a9"/>
<path fill="#657449" d="M0 161Q35 147 65 155T131 165Q180 153 207 159T280 146V211H0Z"/>
<path fill="#4a603b" d="M0 149Q40 158 72 173T174 176T280 157V221H0Z"/>
<path fill="#344b30" d="M0 168Q41 185 106 189T280 175V320H0Z"/>
<path fill="#93a075" d="M0 189Q52 196 161 194Q257 194 280 187V202Q195 199 130 203T0 201Z"/>
<path fill="#839467" d="M0 209C125 220 169 198 280 210V222C187 208 66 242 0 221Z"/>
<path fill="#738559" d="M0 229C89 252 181 217 280 231V251C188 224 91 273 0 242Z"/>
<path fill="#61764d" d="M0 251C89 286 208 227 280 263V296C191 242 107 316 0 279Z"/>
<path fill="#c6c694" opacity=".65" d="M147 197l54-1-28 2zM162 211l30-1-22 2zM138 235l49-3-17 3z"/>
<path fill="#26351f" d="M0 276Q52 304 126 291T280 284V320H0Z"/>
<!-- Padi di tepi sawah -->
<g transform="translate(0 294) rotate(-15) scale(0.8075)" style="--jeda:-5.40s;color:#26351f"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(20 299) rotate(3) scale(0.646)" style="--jeda:-5.18s;color:#26351f"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(36 307) rotate(-5) scale(0.51)" style="--jeda:-5.00s;color:#26351f"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(60 308) rotate(3) scale(0.442)" style="--jeda:-4.74s;color:#26351f"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(87 310) rotate(7) scale(0.306)" style="--jeda:-4.44s;color:#26351f"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(198 301) rotate(-4) scale(0.2635)" style="--jeda:-3.22s;color:#26351f"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(230 300) rotate(1) scale(0.493)" style="--jeda:-2.87s;color:#26351f"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(255 294) rotate(-7) scale(0.68)" style="--jeda:-2.60s;color:#26351f"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(279 304) rotate(6) scale(0.8925)" style="--jeda:-2.33s;color:#26351f"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(14 302) rotate(-1) scale(0.986)" style="--jeda:-5.37s">
 <g class="rumpun">
  <use href="#daun" color="#354523"/>
  <path d="M0 0Q-6-39 0-71" stroke="#b5a966" stroke-width="1.6"/>
  <g transform="translate(0 -71)"><g class="malai"><use href="#ujung" color="#ebd18a" transform="scale(1 1)"/></g></g>
 </g>
</g>
<g transform="translate(36 306) rotate(3) scale(0.7735)" style="--jeda:-5.05s">
 <g class="rumpun">
  <use href="#daun" color="#354523"/>
  <path d="M0 0Q-6-39 0-71" stroke="#b5a966" stroke-width="1.6"/>
  <g transform="translate(0 -71)"><g class="malai"><use href="#ujung" color="#d8b96d" transform="scale(1 1)"/></g></g>
 </g>
</g>
<g transform="translate(53 311) rotate(8) scale(0.6035)" style="--jeda:-4.82s">
 <g class="rumpun">
  <use href="#daun" color="#354523"/>
  <path d="M0 0Q-6-39 0-71" stroke="#b5a966" stroke-width="1.6"/>
  <g transform="translate(0 -71)"><g class="malai"><use href="#ujung" color="#bda963" transform="scale(1 1)"/></g></g>
 </g>
</g>
<g transform="translate(222 301) rotate(-6) scale(0.561)" style="--jeda:-2.96s">
 <g class="rumpun">
  <use href="#daun" color="#354523"/>
  <path d="M0 0Q-6-39 0-71" stroke="#b5a966" stroke-width="1.6"/>
  <g transform="translate(0 -71)"><g class="malai"><use href="#ujung" color="#c7ae67" transform="scale(-1 1)"/></g></g>
 </g>
</g>
<g transform="translate(247 299) rotate(-2) scale(0.7565)" style="--jeda:-2.68s">
 <g class="rumpun">
  <use href="#daun" color="#354523"/>
  <path d="M0 0Q-6-39 0-71" stroke="#b5a966" stroke-width="1.6"/>
  <g transform="translate(0 -71)"><g class="malai"><use href="#ujung" color="#edd08a" transform="scale(-1 1)"/></g></g>
 </g>
</g>
<g transform="translate(268 300) rotate(0) scale(0.918)" style="--jeda:-2.40s">
 <g class="rumpun">
  <use href="#daun" color="#354523"/>
  <path d="M0 0Q-6-39 0-71" stroke="#b5a966" stroke-width="1.6"/>
  <g transform="translate(0 -71)"><g class="malai"><use href="#ujung" color="#dcc078" transform="scale(-1 1)"/></g></g>
 </g>
</g>
<g transform="translate(0 323) scale(0.833)" style="--jeda:-5.25s;color:#1e301c"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(19 324) scale(0.527)" style="--jeda:-5.04s;color:#1e301c"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(44 325) scale(0.629)" style="--jeda:-4.77s;color:#1e301c"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(65 322) scale(0.4845)" style="--jeda:-4.54s;color:#1e301c"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(95 323) scale(0.3315)" style="--jeda:-4.21s;color:#1e301c"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(206 323) scale(0.34)" style="--jeda:-2.98s;color:#1e301c"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(230 324) scale(0.544)" style="--jeda:-2.72s;color:#1e301c"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(251 322) scale(0.663)" style="--jeda:-2.49s;color:#1e301c"><g class="rumpun"><use href="#daun"/></g></g>
<g transform="translate(279 321) scale(0.782)" style="--jeda:-2.18s;color:#1e301c"><g class="rumpun"><use href="#daun"/></g></g>
</svg>
    </div>
  </nav>
</aside>
