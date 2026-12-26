<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login | SiPanen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container" style="max-width: 420px">
    <div class="text-center mb-4">
        <i class="bi bi-basket2-fill text-success" style="font-size:3rem"></i>
        <h1 class="h4 mt-2 mb-0">SiPanen</h1>
        <p class="text-muted">Sistem Distribusi Hasil Panen</p>
    </div>

    <div class="card border-0 shadow-sm">
        <form id="formLogin" class="card-body p-4">
            <div id="galat" class="alert alert-danger d-none"></div>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-success w-100" id="tombol">Masuk</button>
        </form>
    </div>
    <p class="text-center small text-muted mt-3">Akun uji tersedia pada README.md (petugas dan pimpinan).</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios@1.7.9/dist/axios.min.js"></script>
<script>
    axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;
    axios.defaults.headers.common['Accept'] = 'application/json';

    document.getElementById('formLogin').addEventListener('submit', async (ev) => {
        ev.preventDefault();
        const galat = document.getElementById('galat');
        const tombol = document.getElementById('tombol');
        galat.classList.add('d-none');
        tombol.disabled = true;
        try {
            // Permintaan Axios ke API Laravel
            const { data } = await axios.post('/api/login', {
                email: document.getElementById('email').value,
                password: document.getElementById('password').value,
            });
            window.location = data.redirect;
        } catch (e) {
            const d = e.response?.data;
            galat.textContent = d?.message ?? 'Tidak dapat terhubung ke server.';
            galat.classList.remove('d-none');
            tombol.disabled = false;
        }
    });
</script>
</body>
</html>
