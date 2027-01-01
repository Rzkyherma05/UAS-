<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>SiPanen | @if($__env->hasSection('title'))@yield('title')@else @yield('judul', 'Beranda')@endif</title>
<link rel="preload" as="image" href="/images/sawah.jpg">
<style>
*{box-sizing:border-box}
body{margin:0;background:#D3C6A8;color:#354024;font:16px system-ui;--w:min(262px,80vw)}
aside{position:fixed;inset:0 auto 0 0;width:var(--w);background:#354024;color:#E5D7C4;transition:transform .3s;z-index:2}
aside.closed{transform:translateX(-100%)}
nav{padding:26px 20px 0;height:100%;overflow:auto;display:flex;flex-direction:column}
.brand-side,footer,#toggle-menu{display:flex;align-items:center}
.brand-side{font-family:Georgia,serif;font-size:28px;letter-spacing:-1px;gap:11px;margin:0 8px 18px;color:#E5D7C4;text-decoration:none}
svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linejoin:round;stroke-linecap:round}
.brand-side svg{width:40px;height:40px;padding:7px;border-radius:13px;background:#8B4513;color:#FFF9ED;flex:none}
#toggle-menu{
  position:absolute;top:32px;left:100%;border:0;border-radius:0 16px 16px 0;
  width:40px;height:44px;justify-content:center;cursor:pointer;
  background:#CFBB99;color:#354024;
}
.closed #toggle-menu svg{transform:rotate(180deg)}
.user-pill{margin:0 6px 12px;padding:9px 12px;border-radius:12px;background:#2a341c;font-size:13px;line-height:1.35}
.user-pill span{display:block;font-size:10px;text-transform:uppercase;letter-spacing:.08em;color:#CFBB99}
.nav-links{display:flex;flex-direction:column;gap:5px;margin:0 6px 10px}
.nav-link{
  display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:10px;
  color:#E5D7C4;text-decoration:none;font-size:14px;transition:background .2s;
}
.nav-link svg{width:17px;height:17px;flex:none}
.nav-link:hover{background:#ffffff14}
.nav-link.active{background:#8B4513;color:#FFF9ED;font-weight:600}
.btn-logout{
  width:calc(100% - 12px);margin:0 6px 14px;padding:9px 12px;border-radius:10px;
  border:1px solid #E5D7C440;background:transparent;color:#E5D7C4;
  font:500 13px system-ui;cursor:pointer;display:flex;align-items:center;gap:10px;transition:background .2s,opacity .2s;
}
.btn-logout:hover:not(:disabled){background:#ffffff14}
.btn-logout:disabled{opacity:.6;cursor:not-allowed}
section{margin-left:var(--w);transition:margin .3s;min-height:100dvh;display:flex;flex-direction:column}
.closed+section{margin:0}
.topbar{
  display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;
  min-height:76px;padding:32px 5% 12px 60px;
  border-bottom:1px solid #35402418;font-size:14px;color:#4C3D19;
}
.topbar-crumb{display:flex;align-items:center;gap:8px}
.topbar-crumb a{color:#4C3D19;text-decoration:none;font-family:Georgia,serif;font-size:16px}
.topbar-crumb a:hover{text-decoration:underline}
.topbar-crumb strong{color:#354024;font-weight:600}
.topbar-user{
  display:inline-flex;align-items:center;gap:8px;
  padding:6px 12px;border-radius:999px;background:#F6EFE2;border:1px solid #35402422;font-size:13px;
}
.topbar-dot{width:8px;height:8px;border-radius:50%;background:#354024;flex:none}
.topbar-dot.pimpinan{background:#8B4513}
.topbar-role{
  font-size:11px;text-transform:uppercase;letter-spacing:.06em;
  color:#4C3D19;padding-left:8px;border-left:1px solid #35402426;
}
main{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:28px 24px 44px;position:relative;isolation:isolate;gap:12px}
h1{font-family:Georgia,serif;font-size:clamp(32px,5vw,60px);font-weight:normal;margin:10px 0 6px;letter-spacing:-1px}
p{color:#4C3D19;margin:0}
.role-badge{
  display:inline-block;padding:5px 14px;border-radius:999px;
  background:#354024;color:#FFF9ED;font-size:12px;letter-spacing:.06em;text-transform:uppercase;margin-bottom:4px;
}
.role-badge.pimpinan{background:#8B4513}
.flash{
  width:min(820px,100%);margin:0 auto 4px;padding:12px 16px;border-radius:12px;
  font-size:14px;text-align:left;line-height:1.45;
}
.flash.hidden{display:none}
.flash-error{background:#f8dfd9;color:#8c2414;border:1px solid #dfaaa0}
.flash-success{background:#e4edd8;color:#283d19;border:1px solid #b6c99b}
footer{justify-content:space-between;background:#354024;color:#E5D7C4;padding:22px 5%;font-size:14px;gap:10px;flex-wrap:wrap}
@media(max-width:720px){section{margin:0}aside:not(.closed)+section:before{content:"";position:fixed;inset:0;background:#35402440;z-index:1}footer{font-size:12px}.topbar{padding:32px 16px 12px 56px}}
@media(max-width:480px){.topbar-name{display:none}.topbar-role{padding-left:0;border-left:0}}
@media(max-height:700px){nav{padding-top:18px}.brand-side{margin-bottom:12px}.user-pill{margin-bottom:8px;padding:7px 10px}.nav-link{padding:7px 10px}.btn-logout{padding:7px 10px;margin-bottom:8px}}
@media(prefers-reduced-motion:reduce){aside,section{transition:none}.rain{display:none}.rumpun,.malai{animation:none}}
.rain{position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:-2;mask-image:radial-gradient(ellipse at 50% 50%,transparent 12%,black 48%)}
.rain i{
  position:absolute;top:-48px;width:var(--size);aspect-ratio:0.68;
  border-radius:55% 48% 52% 52% / 65% 65% 37% 37%;
  background:radial-gradient(ellipse at 32% 44%,#ffd49c99,transparent 28%),linear-gradient(#361720 8%,#882b1b 42%,#ce5c20 76%,#f3ab43);
  animation:fall var(--speed) linear infinite;animation-delay:var(--start);filter:blur(.45px)
}
@keyframes fall{0%{transform:translate(0,0) rotate(25deg)}50%{transform:translate(var(--drift),48dvh) rotate(155deg)}100%{transform:translate(0,104dvh) rotate(295deg)}}
.sawah{margin:auto -20px 0;flex:none}
.sawah svg{width:100%;height:auto;display:block;stroke:none}
/* Gerak dimulai dari pangkal. Ujung tangkai mengikuti sedikit lebih lambat. */
.rumpun,.malai{transform-origin:0 0;animation:semilir 5.4s ease-in-out infinite;animation-delay:var(--jeda)}
.malai{animation-name:angguk;animation-delay:calc(var(--jeda) + .19s)}
@keyframes semilir{
 0%,100%{transform:rotate(-4deg)}
 33%{transform:rotate(9deg)}
 55%{transform:rotate(1deg)}
 70%{transform:rotate(5deg)}
}
@keyframes angguk{
 0%,100%{transform:rotate(-4deg)}
 33%{transform:rotate(8deg)}
 55%{transform:rotate(-1deg)}
 70%{transform:rotate(4deg)}
}
body::before {
    content: "";
    position: fixed;
    left: 0; right: 0; bottom: 0;
    height: 80vh;
    z-index: -1;
    pointer-events: none;
    background: url('/images/sawah.jpg') center bottom / cover no-repeat;
    opacity: .55;
    -webkit-mask-image: linear-gradient(to bottom, transparent, #000 60%);
    mask-image: linear-gradient(to bottom, transparent, #000 60%);
}

@view-transition { navigation: auto; }

/* Bagian ini dianggap tetap di tempat */
aside { view-transition-name: sidebar; }
.topbar { view-transition-name: topbar; }
footer { view-transition-name: kaki; }
/* Hanya isi halaman yang bergerak */
main { view-transition-name: isi; }

::view-transition-old(isi) {
    animation: isi-keluar .18s ease-in both;
}
::view-transition-new(isi) {
    animation: isi-masuk .4s cubic-bezier(.2,.7,.2,1) .12s both;
}
@keyframes isi-keluar {
    to { opacity: 0; transform: translateY(-10px); }
}
@keyframes isi-masuk {
    from { opacity: 0; transform: translateY(24px); }
}

@media (prefers-reduced-motion: reduce) {
    @view-transition { navigation: none; }
}
/* Sub menu Pesanan terbuka dan tertutup seperti bergulir */
:root { interpolate-size: allow-keywords; }

aside details::details-content {
    height: 0;
    overflow: hidden;
    transition: height .45s cubic-bezier(.2,.7,.2,1), content-visibility .45s allow-discrete;
}
aside details[open]::details-content { height: auto; }

/* Tiap menu muncul bergiliran */
aside details[open] > a { animation: gulir .35s ease-out both; }
aside details[open] > a:nth-of-type(2) { animation-delay: .05s; }
aside details[open] > a:nth-of-type(3) { animation-delay: .1s; }
aside details[open] > a:nth-of-type(4) { animation-delay: .15s; }
aside details[open] > a:nth-of-type(5) { animation-delay: .2s; }
aside details[open] > a:nth-of-type(6) { animation-delay: .25s; }

@keyframes gulir {
    from { opacity: 0; transform: translateY(-10px); }
}

@media (prefers-reduced-motion: reduce) {
    aside details::details-content { transition: none; }
    aside details[open] > a { animation: none; }
}
</style>
@stack('styles')
</head>
<body>
@php $roleUser = auth()->user()->role ?? 'petugas'; @endphp
@include('partials.sidebar', ['roleUser' => $roleUser])
<section>
  @include('partials.navbar', ['roleUser' => $roleUser])
  <main>
    <div class="rain" id="rain-main" aria-hidden="true"></div>
    <div id="api-flash" class="flash hidden" role="status"></div>
    @if(session('error'))
      <div class="flash flash-error">{{ session('error') }}</div>
    @endif
    @if(session('success'))
      <div class="flash flash-success">{{ session('success') }}</div>
    @endif
    @includeWhen(request()->routeIs('pesanan.*'), 'partials.pesanan-tabs')
    @if($__env->hasSection('content'))
      @yield('content')
    @else
      @yield('isi')
    @endif
  </main>
  @include('partials.footer')
</section>

<!-- Axios CDN (bisa diganti ke bundle Vite jika Anda memakai npm run build) -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
const csrfMeta = document.querySelector('meta[name="csrf-token"]');
if (typeof axios !== 'undefined') {
  axios.defaults.withCredentials = true;
  axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
  axios.defaults.headers.common['Accept'] = 'application/json';
  if (csrfMeta) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfMeta.content;
  }
}

window.showFlash = function (type, message) {
  const el = document.getElementById('api-flash');
  if (!el) return;
  if (!message) {
    el.className = 'flash hidden';
    el.textContent = '';
    return;
  }
  el.className = 'flash ' + (type === 'error' ? 'flash-error' : 'flash-success');
  el.textContent = message;
};

async function prosesLogout() {
  if (typeof axios === 'undefined') {
    window.showFlash('error', 'Axios gagal dimuat. Periksa koneksi internet Anda.');
    return;
  }
  const btn = document.getElementById('btn-logout');
  btn.disabled = true;
  try {
    const res = await axios.post("{{ route('api.logout', [], false) }}");
    window.location.href = (res.data && res.data.redirect) || '/login';
  } catch (err) {
    if (err.response && err.response.status === 401) {
      window.location.href = '/login';
      return;
    }
    const msg = (err.response && err.response.data && err.response.data.message)
      || 'Gagal keluar. Silakan coba lagi.';
    window.showFlash('error', msg);
    btn.disabled = false;
  }
}

const side = document.querySelector('aside');
const toggle = document.getElementById('toggle-menu');
const nav = document.getElementById('menu');
const mobile = matchMedia('(max-width:720px)');
function show(open) {
  side.classList.toggle('closed', !open);
  nav.inert = !open;
  toggle.setAttribute('aria-expanded', open);
  toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
}
toggle.onclick = () => show(nav.inert);
mobile.onchange = () => show(!mobile.matches);
show(!mobile.matches);
const rain = document.getElementById('rain-main');
for (let i = 0; i < (mobile.matches ? 12 : 26); i++) {
  const fruit = document.createElement('i');
  fruit.style.cssText = 'left:' + ((i * 37 + 2) % 99) + '%;opacity:' + (0.09 + 0.025 * (i % 5)) + ';--size:' + (10 + i % 8 * 2) + 'px;--speed:' + (11 + i % 7) + 's;--start:-' + ((i * 7.31) % (11 + i % 7)) + 's;--drift:' + (i % 2 ? 1 : -1) * (18 + i) + 'px';
  rain.append(fruit);
}
document.onkeydown = e => { if (e.key === 'Escape') { show(false); toggle.focus(); } };
document.querySelector('section').onclick = () => { if (mobile.matches && !nav.inert) show(false); };
</script>
<script src="{{ asset('js/sipanen.js') }}"></script>
@stack('scripts')
<script type="speculationrules">
{ "prerender": [{ "where": { "href_matches": "/*" }, "eagerness": "moderate" }] }
</script>

<div id="garis-muat" aria-hidden="true"></div>
<style>
#garis-muat{position:fixed;top:0;left:0;height:3px;width:0;background:#8B4513;z-index:10;opacity:0}
#garis-muat.jalan{width:90%;opacity:1;transition:width 2s cubic-bezier(.1,.7,.2,1)}
main{transition:opacity .2s}
main.pergi{opacity:.5}
</style>
</body>
</html>
