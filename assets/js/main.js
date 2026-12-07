(window.__jsv = window.__jsv || {})['main'] = 3;
// Titik masuk: jalankan setelah halaman selesai dimuat.
// Tiap langkah hanya jalan jika elemennya ada, dan error satu langkah tidak menghentikan yang lain.
function jalankan(nama, fn) {
    try { fn(); } catch (err) { console.error('Gagal menjalankan ' + nama + ':', err); }
}

window.addEventListener('load', function() {
    if (document.getElementById('filterProvinsiWK')) jalankan('filter wisata/kuliner', initFilterWisataKuliner);
    if (document.getElementById('komoditas-grid')) jalankan('daftar komoditas', renderKomoditasList);
    if (document.getElementById('wisata-grid')) jalankan('daftar wisata', renderWisataList);
    if (document.getElementById('kuliner-grid')) jalankan('daftar kuliner', renderKulinerList);

    const kanvas = document.getElementById('regionProductionChart');
    if (kanvas && window.DETAIL_PROVINSI_NAMA) {
        if (typeof Chart === 'undefined') {
            kanvas.insertAdjacentHTML('afterend',
                '<div class="alert alert-warning small mt-2">Grafik tidak bisa dimuat (library Chart.js belum termuat, cek koneksi internet).</div>');
        } else {
            jalankan('grafik provinsi', () => initRegionChart(window.DETAIL_PROVINSI_NAMA));
        }
    }
});