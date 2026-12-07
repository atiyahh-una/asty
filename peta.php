<?php
require __DIR__ . '/includes/app_init.php';

$lokasiSumatra = getLokasiPeta($pdo);
$pilihProvinsi = trim((string)($_GET['provinsi'] ?? ''));   // dari tombol "Peta" di daftar provinsi

$pageTitle   = 'Peta Sumatera';
$activePage  = 'peta';
$headExtra   = '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">' . "\n"
             . '<link rel="stylesheet" href="assets/css/peta.css">' . "\n"
             . '<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>';
$pageScripts = ['assets/js/peta-map.js'];

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="container-fluid px-4 py-3">
<?php include __DIR__ . '/sections/peta-gis.php'; ?>
</div>

<script>const dataLokasi = <?= jsonForScript($lokasiSumatra) ?>;</script>

<?php include __DIR__ . '/includes/layout_end.php';