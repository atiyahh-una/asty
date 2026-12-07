<!-- Library -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Data dari database -->
<?php include __DIR__ . '/data-js.php'; ?>

<!-- Modul aplikasi (urutan: core dulu, main terakhir) -->
<script src="assets/js/core.js"></script>
<script src="assets/js/map-control.js"></script>
<script src="assets/js/provinsi.js"></script>
<script src="assets/js/kabupaten.js"></script>
<script src="assets/js/komoditas.js"></script>
<script src="assets/js/wisata-kuliner.js"></script>
<script src="assets/js/search.js"></script>
<script src="assets/js/main.js"></script>
<?php foreach ($pageScripts ?? [] as $src): ?>
<script src="<?= e($src) ?>"></script>
<?php endforeach; ?>

<script>
// Peringatan jika ada file JavaScript yang belum diganti dengan versi terbaru
(function () {
    var perlu = ['core', 'map-control', 'provinsi', 'kabupaten', 'komoditas', 'wisata-kuliner', 'search', 'main'];
    if (document.getElementById('map')) perlu.push('peta-map');
    var v = window.__jsv || {};
    var usang = perlu.filter(function (n) { return v[n] !== 3; });
    if (!usang.length) return;
    var kotak = document.createElement('div');
    kotak.className = 'alert alert-danger m-3';
    kotak.textContent = 'File JavaScript belum versi terbaru: ' + usang.map(function (n) { return n + '.js'; }).join(', ') +
        '. Timpa file tersebut di folder assets/js, lalu muat ulang dengan Ctrl+Shift+R.';
    document.body.insertBefore(kotak, document.body.firstChild);
})();
</script>
</body>
</html>