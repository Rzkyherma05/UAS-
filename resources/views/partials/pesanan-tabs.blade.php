<div role="navigation" aria-label="Menu pesanan" style="display:flex;flex-direction:row;flex-wrap:wrap;gap:10px;width:min(1200px,100%)">
    @foreach (['tambah' => 'Buat Pesanan', 'daftar' => 'Daftar', 'berjalan' => 'Berjalan',
        'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan', 'cari' => 'Cari'] as $r => $nama)
        <a href="{{ route('pesanan.'.$r) }}" style="padding:11px 22px;border-radius:12px;text-decoration:none;font-weight:600;font-size:14px;border:1px solid #35402422;{{ request()->routeIs('pesanan.'.$r) ? 'background:#8B4513;color:#FFF9ED' : 'background:#F6EFE2;color:#354024' }}">{{ $nama }}</a>
    @endforeach
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const bar = document.querySelector('[aria-label="Menu pesanan"]');
    let kartu = document.querySelector('main table, main form');
    // naik sampai ketemu kotak kartunya (yang sudutnya membulat)
    while (kartu && !parseFloat(getComputedStyle(kartu).borderTopLeftRadius)) {
        kartu = kartu.parentElement;
    }
    if (!kartu || kartu.tagName === 'MAIN') return;

    const samakan = () => bar.style.width = kartu.offsetWidth + 'px';
    new ResizeObserver(samakan).observe(kartu);
    samakan();
});
</script>