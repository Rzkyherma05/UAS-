/*
 * SiPanen: pustaka kecil di atas Axios untuk halaman Blade.
 * Semua data dibaca/disimpan lewat API Laravel (/api/...), responsnya JSON.
 */
(function () {
    'use strict';
    const SP = (window.SiPanen = {});

    // ---------- Utilitas ----------
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) =>
        ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const ambil = (o, jalur) => jalur.split('.').reduce((a, k) => (a == null ? a : a[k]), o);
    const angka = (n) => (n === null || n === undefined || n === '' ? '-'
        : Number(n).toLocaleString('id-ID', { maximumFractionDigits: 2 }));
    const hariIni = () => new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);

    // Isi template "{kode} - {pengecer.nama_toko}" dari objek; tanpa kurung kurawal dianggap nama kolom.
    function tpl(o, s) {
        if (!s.includes('{')) return String(ambil(o, s) ?? '');
        return s.replace(/\{([^}]+)\}/g, (_, k) => {
            const v = ambil(o, k);
            if (v == null) return '';
            return typeof v === 'number' || /^-?\d+\.\d+$/.test(v) ? angka(v) : v;
        });
    }

    const warna = { baru: 'secondary', sebagian: 'warning', selesai: 'success', batal: 'danger', dikirim: 'info',
        diterima: 'success', tersedia: 'success', dipakai: 'warning', perawatan: 'danger', terjadwal: 'info' };

    function format(v, f) {
        if (v === null || v === undefined || v === '') return '<span class="text-muted">-</span>';
        switch (f) {
            case 'angka':   return angka(v);
            case 'kg':      return angka(v) + ' kg';
            case 'persen':  return angka(v) + '%';
            case 'tanggal': { const [y, m, d] = String(v).slice(0, 10).split('-'); return `${d}/${m}/${y}`; }
            case 'waktu':   return esc(new Date(v).toLocaleString('id-ID'));
            case 'status':  return `<span class="badge text-bg-${warna[v] || 'secondary'} text-capitalize">${esc(v)}</span>`;
            default:        return esc(v);
        }
    }

    SP.esc = esc; SP.angka = angka; SP.format = format;

    // ---------- Notifikasi & pesan galat ----------
    SP.notif = function (html, tipe = 'success') {
        let w = document.getElementById('notif');
        if (!w) {
            w = document.createElement('div');
            w.id = 'notif';
            w.className = 'position-fixed top-0 end-0 p-3';
            w.style.zIndex = 2000;
            w.style.maxWidth = '420px';
            document.body.appendChild(w);
        }
        const a = document.createElement('div');
        a.className = `alert alert-${tipe} shadow alert-dismissible fade show`;
        a.innerHTML = html + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        w.appendChild(a);
        setTimeout(() => a.remove(), 7000);
    };

    SP.galat = function (e) {
        const r = e.response;
        if (!r) return '<strong>Tidak dapat terhubung ke server.</strong>';
        const d = r.data || {};
        let t = '<strong>' + esc(d.message || 'Terjadi kesalahan (' + r.status + ').') + '</strong>';
        if (d.errors) t += '<ul class="mb-0 mt-1">' + Object.values(d.errors).flat().map((x) => `<li>${esc(x)}</li>`).join('') + '</ul>';
        return t;
    };

    // ---------- Pilihan (select) dari API ----------
    SP.pilihan = async function (sumber) {
        const u = '/api/' + sumber.url + (sumber.url.includes('?') ? '&' : '?') + 'semua=1';
        const { data } = await axios.get(u);
        return Array.isArray(data) ? data : data.data;
    };

    SP.isiPilihan = async function (sel, f, nilai) {
        let html = `<option value="">${esc(f.kosong || '-- pilih --')}</option>`;
        if (f.opsi) {
            html += Object.entries(f.opsi).map(([v, l]) => `<option value="${esc(v)}">${esc(l)}</option>`).join('');
        } else if (f.sumber) {
            const baris = await SP.pilihan(f.sumber);
            html += baris.map((r) => `<option value="${esc(ambil(r, f.sumber.nilai || 'id'))}" data-row="${esc(JSON.stringify(r))}">${esc(tpl(r, f.sumber.label))}</option>`).join('');
        }
        sel.innerHTML = html;
        if (nilai !== undefined && nilai !== null) sel.value = String(nilai);
    };

    // ---------- Form ----------
    function htmlField(f, nilai) {
        let v = nilai ?? f.default ?? '';
        if (v === 'today') v = hariIni();
        if (f.type === 'date') v = String(v).slice(0, 10);
        const req = f.required ? ' required' : '';
        let ctl;
        if (f.type === 'select') {
            ctl = `<select class="form-select" name="${f.name}" data-field="${f.name}"${req}></select>`;
        } else if (f.type === 'textarea') {
            ctl = `<textarea class="form-control" name="${f.name}" rows="3"${req}>${esc(v)}</textarea>`;
        } else {
            ctl = `<input class="form-control" type="${f.type || 'text'}" name="${f.name}" value="${esc(v)}"${req}`
                + (f.step ? ` step="${f.step}"` : '') + (f.min !== undefined ? ` min="${f.min}"` : '') + '>';
        }
        return `<div class="mb-3"><label class="form-label">${esc(f.label)}${f.required ? ' <span class="text-danger">*</span>' : ''}</label>${ctl}`
            + (f.bantuan ? `<div class="form-text">${esc(f.bantuan)}</div>` : '') + '</div>';
    }

    SP.renderForm = async function (wadah, fields, data = {}, mode = 'tambah') {
        const daftar = fields.filter((f) => !(mode === 'ubah' && f.hanyaTambah));
        wadah.innerHTML = daftar.map((f) => htmlField(f, data[f.name])).join('');
        await Promise.all(daftar.filter((f) => f.type === 'select').map((f) =>
            SP.isiPilihan(wadah.querySelector(`[data-field="${f.name}"]`), f, data[f.name] ?? f.default)));
    };

    SP.bacaForm = function (form) {
        const o = {};
        new FormData(form).forEach((v, k) => { o[k] = v === '' ? null : v; });
        return o;
    };

    // Form satu halaman (halaman "Tambah ..."): POST ke API lalu pindah halaman.
    // Perilaku khusus halaman dapat dipasang lewat window.SPHook[kunci] = { siap, sukses, galat }.
    SP.formHalaman = async function (c) {
        const root = document.getElementById('form-' + c.kunci);
        const wadah = root.querySelector('.isi-form');
        const galat = root.querySelector('.galat-form');
        const form = root.querySelector('form');
        let hook = {};

        await SP.renderForm(wadah, c.fields, {}, 'tambah');
        // dibaca setelah form tampil, agar hook yang dipasang halaman (script di bawah partial) sudah terdaftar
        hook = (window.SPHook || {})[c.kunci] || {};
        if (hook.siap) hook.siap(form);

        form.addEventListener('submit', async (ev) => {
            ev.preventDefault();
            galat.classList.add('d-none');
            const tombol = ev.submitter;
            if (tombol) tombol.disabled = true;
            try {
                const res = await axios.post('/api/' + c.endpoint, SP.bacaForm(form));
                SP.notif(esc(res.data.message || 'Tersimpan.'));
                if (hook.sukses) hook.sukses(res.data, form);
                else if (c.redirect) setTimeout(() => { window.location = c.redirect; }, 800);
                else form.reset();
            } catch (e) {
                galat.innerHTML = SP.galat(e);
                galat.classList.remove('d-none');
                if (hook.galat) hook.galat(e, form);
            } finally {
                if (tombol) tombol.disabled = false;
            }
        });
    };

    // ---------- Tabel + CRUD ----------
    SP.crud = function (c) {
        const root = document.getElementById('crud-' + c.kunci);
        const tbody = root.querySelector('tbody');
        const info = root.querySelector('.info');
        const pager = root.querySelector('.pager');
        const bar = root.querySelector('.filter-bar');
        const modalEl = document.getElementById('modal-' + c.kunci);
        const detailEl = document.getElementById('detail-' + c.kunci);
        const modal = new bootstrap.Modal(modalEl);
        const detail = new bootstrap.Modal(detailEl);
        const lebarKolom = c.kolom.length + 1 + (c.aksi.length ? 1 : 0);

        let rows = [], hal = 1, dari = 1, q = '', filt = {}, editId = null;

        // --- filter tambahan ---
        (c.filter || []).forEach((f) => {
            const col = document.createElement('div');
            col.className = 'col-md-3';
            col.innerHTML = `<select class="form-select" data-nama="${f.name}" aria-label="${esc(f.label)}"></select>`;
            let el;
            if (f.opsi || f.sumber) {
                el = col.firstChild;
                SP.isiPilihan(el, Object.assign({ kosong: f.label }, f), '');
            } else {
                col.innerHTML = `<input class="form-control" type="${f.type || 'text'}" data-nama="${f.name}" placeholder="${esc(f.label)}" title="${esc(f.label)}">`;
                el = col.firstChild;
            }
            bar.appendChild(col);
            let t;
            el.addEventListener(el.tagName === 'INPUT' && (f.type || 'text') === 'text' ? 'input' : 'change', () => {
                clearTimeout(t);
                t = setTimeout(() => { el.value ? (filt[f.name] = el.value) : delete filt[f.name]; hal = 1; muat(); }, 250);
            });
        });

        const cari = root.querySelector('.input-cari');
        if (cari) {
            let t;
            cari.addEventListener('input', () => {
                clearTimeout(t);
                t = setTimeout(() => { q = cari.value.trim(); hal = 1; muat(); }, 300);
            });
        }

        // --- muat data ---
        async function muat() {
            tbody.innerHTML = `<tr><td colspan="${lebarKolom}" class="text-center text-muted py-4">Memuat data...</td></tr>`;
            try {
                const params = Object.assign({}, c.param, filt, q ? { q } : {}, { page: hal });
                const { data } = await axios.get('/api/' + c.endpoint, { params });
                rows = Array.isArray(data) ? data : data.data;
                dari = Array.isArray(data) ? 1 : (data.from || 1);
                gambar();
                paging(Array.isArray(data) ? null : data);
            } catch (e) {
                tbody.innerHTML = `<tr><td colspan="${lebarKolom}" class="text-center text-danger py-4">Data tidak dapat dimuat.</td></tr>`;
                SP.notif(SP.galat(e), 'danger');
            }
            document.dispatchEvent(new CustomEvent('sipanen:dimuat', { detail: { kunci: c.kunci } }));
        }

        const btn = (i, a, w, ikon, t) =>
            `<button type="button" class="btn btn-sm btn-${w} me-1" data-aksi="${a}" data-i="${i}" title="${t}"><i class="bi ${ikon}"></i></button>`;

        function tombol(a, r, i) {
            switch (a) {
                case 'detail':     return btn(i, 'detail', 'info', 'bi-eye', 'Detail');
                case 'ubah':       return r.status === 'batal' ? '' : btn(i, 'ubah', 'warning', 'bi-pencil', 'Ubah');
                case 'hapus':      return btn(i, 'hapus', 'danger', 'bi-trash', 'Hapus');
                case 'batal':      return r.status === 'baru' ? btn(i, 'batal', 'outline-danger', 'bi-x-circle', 'Batalkan pesanan') : '';
                case 'konfirmasi': return r.status === 'dikirim' ? btn(i, 'konfirmasi', 'success', 'bi-check2-circle', 'Konfirmasi diterima') : '';
                default:           return '';
            }
        }

        function gambar() {
            if (!rows.length) {
                tbody.innerHTML = `<tr><td colspan="${lebarKolom}" class="text-center text-muted py-4">Belum ada data.</td></tr>`;
                return;
            }
            tbody.innerHTML = rows.map((r, i) => '<tr><td>' + (dari + i) + '</td>'
                + c.kolom.map((k) => '<td>' + format(ambil(r, k.key), k.format) + '</td>').join('')
                + (c.aksi.length ? '<td class="text-nowrap">' + c.aksi.map((a) => tombol(a, r, i)).join('') + '</td>' : '')
                + '</tr>').join('');
        }

        function paging(m) {
            if (!m) { info.textContent = rows.length + ' data'; pager.innerHTML = ''; return; }
            info.textContent = `Menampilkan ${m.from ?? 0}-${m.to ?? 0} dari ${m.total} data`;
            pager.innerHTML = `<button class="btn btn-outline-secondary" ${m.current_page <= 1 ? 'disabled' : ''} data-h="${m.current_page - 1}">&laquo; Sebelumnya</button>`
                + `<button class="btn btn-outline-secondary" disabled>${m.current_page} / ${m.last_page}</button>`
                + `<button class="btn btn-outline-secondary" ${m.current_page >= m.last_page ? 'disabled' : ''} data-h="${m.current_page + 1}">Berikutnya &raquo;</button>`;
        }
        pager.addEventListener('click', (e) => {
            const b = e.target.closest('button[data-h]');
            if (b && !b.disabled) { hal = +b.dataset.h; muat(); }
        });

        // --- aksi baris ---
        async function kirim(metode, url) {
            try {
                const { data } = await axios({ method: metode, url });
                SP.notif(esc(data.message || 'Berhasil.'));
                muat();
            } catch (e) { SP.notif(SP.galat(e), 'danger'); }
        }

        function tampilDetail(r) {
            const daftar = c.detail || c.kolom;
            detailEl.querySelector('.isi-detail').innerHTML = '<dl class="row mb-0">'
                + daftar.map((k) => `<dt class="col-sm-5">${esc(k.label)}</dt><dd class="col-sm-7">${format(ambil(r, k.key), k.format)}</dd>`).join('')
                + '</dl>';
            detail.show();
        }

        tbody.addEventListener('click', (ev) => {
            const b = ev.target.closest('button[data-aksi]');
            if (!b) return;
            const r = rows[+b.dataset.i];
            switch (b.dataset.aksi) {
                case 'detail': return tampilDetail(r);
                case 'ubah':   return bukaForm(r);
                case 'hapus':
                    if (confirm('Hapus data ini?')) kirim('delete', `/api/${c.endpoint}/${r.id}`);
                    return;
                case 'batal':
                    if (confirm('Batalkan pesanan ' + r.kode + '?')) kirim('post', `/api/${c.endpoint}/${r.id}/batal`);
                    return;
                case 'konfirmasi': return kirim('post', `/api/${c.endpoint}/${r.id}/konfirmasi`);
            }
        });

        // --- modal tambah / ubah ---
        async function bukaForm(r) {
            editId = r ? r.id : null;
            modalEl.querySelector('.judul-modal').textContent = (r ? 'Ubah ' : 'Tambah ') + c.judulData.toLowerCase();
            modalEl.querySelector('.galat-modal').classList.add('d-none');
            await SP.renderForm(modalEl.querySelector('.isi-form'), c.fields, r || {}, r ? 'ubah' : 'tambah');
            modal.show();
        }

        const tambah = root.querySelector('.btn-tambah');
        if (tambah) tambah.addEventListener('click', () => bukaForm(null));

        modalEl.querySelector('form').addEventListener('submit', async (ev) => {
            ev.preventDefault();
            const tbn = ev.submitter;
            if (tbn) tbn.disabled = true;
            try {
                const body = SP.bacaForm(ev.target);
                const res = editId
                    ? await axios.put(`/api/${c.endpoint}/${editId}`, body)
                    : await axios.post(`/api/${c.endpoint}`, body);
                modal.hide();
                SP.notif(esc(res.data.message || 'Tersimpan.'));
                muat();
            } catch (e) {
                const g = modalEl.querySelector('.galat-modal');
                g.innerHTML = SP.galat(e);
                g.classList.remove('d-none');
            } finally {
                if (tbn) tbn.disabled = false;
            }
        });

        muat();
        return { muat };
    };

    // ---------- Logout ----------
    SP.logout = async function () {
        try { await axios.post('/api/logout'); } finally { window.location = '/login'; }
    };
})();
