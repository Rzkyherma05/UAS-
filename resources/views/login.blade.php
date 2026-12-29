<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>SiPanen | Masuk</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#D3C6A8;color:#354024;font:16px system-ui;overflow-x:hidden}
#login-view{
  position:fixed;inset:0;display:grid;place-items:center;padding:24px;
  background:#D3C6A8;isolation:isolate;overflow:auto;
}
.login-card{
  width:min(420px,100%);background:#F6EFE2;border:1.5px solid #35402426;
  border-radius:20px;padding:32px 28px;box-shadow:0 20px 50px #35402424;
  position:relative;z-index:2;
}
.brand-login{
  display:flex;align-items:center;justify-content:center;gap:11px;
  font-family:Georgia,serif;font-size:30px;letter-spacing:-1px;
  color:#354024;margin-bottom:6px;
}
.brand-login svg{
  width:42px;height:42px;padding:8px;border-radius:13px;
  background:#8B4513;color:#FFF9ED;
  fill:none;stroke:currentColor;stroke-width:1.8;stroke-linejoin:round;stroke-linecap:round;
}
.login-sub{text-align:center;color:#4C3D19;font-size:14px;margin:0 0 22px}
.role-tabs{
  display:grid;grid-template-columns:1fr 1fr;gap:6px;
  background:#E5D7C4;padding:5px;border-radius:12px;margin-bottom:20px;
}
.role-btn{
  border:0;background:transparent;color:#4C3D19;padding:10px;
  border-radius:9px;font:600 14px system-ui;cursor:pointer;transition:all .2s;
}
.role-btn.active{background:#354024;color:#FFF9ED;box-shadow:0 2px 8px #35402430}
.role-btn.active.pimpinan-tab{background:#8B4513;color:#FFF9ED}
.field{margin-bottom:14px}
.field label{display:block;font-size:13px;font-weight:600;color:#354024;margin-bottom:6px}
.field input{
  width:100%;padding:11px 13px;border-radius:10px;border:1.5px solid #C6B799;
  background:#FFFDF8;color:#354024;font:15px system-ui;outline:none;transition:border-color .2s;
}
.field input:focus{border-color:#354024}
.btn-login{
  width:100%;margin-top:8px;padding:12px;border:0;border-radius:10px;
  background:#354024;color:#FFF9ED;font:600 15px system-ui;cursor:pointer;transition:background .2s,opacity .2s;
}
.btn-login:hover:not(:disabled){background:#465530}
.btn-login.pimpinan-mode{background:#8B4513}
.btn-login.pimpinan-mode:hover:not(:disabled){background:#73380f}
.btn-login:disabled{opacity:.65;cursor:not-allowed}
.login-msg{
  margin-top:12px;font-size:13px;text-align:center;
  min-height:18px;font-weight:500;line-height:1.45;
}
.login-msg.err{color:#9b2c1a}
.login-msg.ok{color:#2d5a1f}
.demo-hint{
  margin-top:16px;padding-top:14px;border-top:1px dashed #C6B799;
  font-size:12px;color:#4C3D19;text-align:center;line-height:1.65;
}
.rain{position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:-2;mask-image:radial-gradient(ellipse at 50% 50%,transparent 12%,black 48%)}
.rain i{
  position:absolute;top:-48px;width:var(--size);aspect-ratio:0.68;
  border-radius:55% 48% 52% 52% / 65% 65% 37% 37%;
  background:radial-gradient(ellipse at 32% 44%,#ffd49c99,transparent 28%),linear-gradient(#361720 8%,#882b1b 42%,#ce5c20 76%,#f3ab43);
  animation:fall var(--speed) linear infinite;animation-delay:var(--start);filter:blur(.45px)
}
@keyframes fall{
  0%{transform:translate(0,0) rotate(25deg)}
  50%{transform:translate(var(--drift),48dvh) rotate(155deg)}
  100%{transform:translate(0,104dvh) rotate(295deg)}
}
@media(prefers-reduced-motion:reduce){.rain{display:none}}
</style>
</head>
<body>
<div id="login-view">
  <div class="rain" id="rain-login" aria-hidden="true"></div>
  <div class="login-card">
    <div class="brand-login">
      <svg viewBox="0 0 24 24"><path d="M12 21v-7C5 14 3 10 3 6q9 0 9 8C12 6 16 3 22 3q0 11-10 11M6 21h12"/></svg>
      SiPanen
    </div>
    <p class="login-sub">Distribusi Hasil Tanam — Silakan masuk sesuai peran Anda</p>

    <div class="role-tabs" role="tablist">
      <button type="button" class="role-btn active" id="tab-petugas" onclick="pilihPeran('petugas')">Petugas</button>
      <button type="button" class="role-btn" id="tab-pimpinan" onclick="pilihPeran('pimpinan')">Pimpinan</button>
    </div>

    <form id="login-form" autocomplete="on">
      <input type="hidden" name="role" id="input-role" value="petugas">

      <div class="field">
        <label for="email" id="label-email">Email Petugas</label>
        <input type="email" id="email" name="email" placeholder="petugas@sipanen.test" required autocomplete="email">
      </div>
      <div class="field">
        <label for="password">Kata Sandi</label>
        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required autocomplete="current-password">
      </div>

      <button type="submit" class="btn-login" id="btn-submit">Masuk sebagai Petugas</button>
      <div class="login-msg" id="login-msg" role="alert"></div>
    </form>

    <div class="demo-hint">
      <strong>Akun dari DatabaseSeeder:</strong><br>
      Petugas: <code>petugas@sipanen.test</code> / <code>password</code><br>
      Pimpinan: <code>pimpinan@sipanen.test</code> / <code>password</code>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
const apiUrlLogin = "{{ route('api.login', [], false) }}";
let roleAktif = 'petugas';

const csrfMeta = document.querySelector('meta[name="csrf-token"]');
if (typeof axios !== 'undefined') {
  axios.defaults.withCredentials = true;
  axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
  axios.defaults.headers.common['Accept'] = 'application/json';
  if (csrfMeta) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfMeta.content;
  }
}

function setMsg(text, type) {
  const el = document.getElementById('login-msg');
  el.textContent = text;
  el.className = 'login-msg' + (type ? ' ' + type : '');
}

function pilihPeran(role) {
  roleAktif = role;
  const isPimpinan = role === 'pimpinan';
  document.getElementById('input-role').value = role;
  document.getElementById('tab-petugas').classList.toggle('active', !isPimpinan);
  const tabPimpinan = document.getElementById('tab-pimpinan');
  tabPimpinan.classList.toggle('active', isPimpinan);
  tabPimpinan.classList.toggle('pimpinan-tab', isPimpinan);
  document.getElementById('label-email').textContent = isPimpinan ? 'Email Pimpinan' : 'Email Petugas';
  document.getElementById('email').placeholder = isPimpinan ? 'pimpinan@sipanen.test' : 'petugas@sipanen.test';
  const btn = document.getElementById('btn-submit');
  btn.textContent = isPimpinan ? 'Masuk sebagai Pimpinan' : 'Masuk sebagai Petugas';
  btn.classList.toggle('pimpinan-mode', isPimpinan);
  setMsg('', '');
}

document.getElementById('login-form').addEventListener('submit', async function (e) {
  e.preventDefault();

  if (typeof axios === 'undefined') {
    setMsg('Axios gagal dimuat. Pastikan koneksi internet aktif untuk memuat CDN Axios.', 'err');
    return;
  }

  const btn = document.getElementById('btn-submit');
  const labelAsli = roleAktif === 'pimpinan' ? 'Masuk sebagai Pimpinan' : 'Masuk sebagai Petugas';
  btn.disabled = true;
  btn.textContent = 'Memproses...';
  setMsg('', '');

  try {
    const res = await axios.post(apiUrlLogin, {
      role: roleAktif,
      email: document.getElementById('email').value.trim(),
      password: document.getElementById('password').value,
    });

    if (res.data && res.data.success) {
      setMsg(res.data.message || 'Login berhasil!', 'ok');
      window.location.href = res.data.redirect || '/beranda';
      return;
    }

    setMsg((res.data && res.data.message) || 'Login gagal.', 'err');
  } catch (err) {
    const status = err.response ? err.response.status : 0;
    const data = err.response ? err.response.data : null;

    if (status === 419) {
      setMsg('Sesi halaman kedaluwarsa (419). Muat ulang halaman (F5) lalu coba lagi.', 'err');
    } else if (data && data.message) {
      setMsg(data.message, 'err');
    } else if (status === 404) {
      setMsg('Endpoint API /api/login tidak ditemukan (404). Pastikan routes/api.php terdaftar di bootstrap/app.php.', 'err');
    } else {
      setMsg('Gagal menghubungi server API. Pastikan php artisan serve sedang berjalan.', 'err');
    }
  } finally {
    btn.disabled = false;
    btn.textContent = labelAsli;
  }
});

const rain = document.getElementById('rain-login');
const mobile = matchMedia('(max-width:720px)');
for (let i = 0; i < (mobile.matches ? 12 : 26); i++) {
  const fruit = document.createElement('i');
  fruit.style.cssText = 'left:' + ((i * 37 + 2) % 99) + '%;opacity:' + (0.09 + 0.025 * (i % 5)) + ';--size:' + (10 + i % 8 * 2) + 'px;--speed:' + (11 + i % 7) + 's;--start:-' + ((i * 7.31) % (11 + i % 7)) + 's;--drift:' + (i % 2 ? 1 : -1) * (18 + i) + 'px';
  rain.append(fruit);
}
</script>
</body>
</html>
