<?php
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';

$pdo = getConnection();

$provinsiList  = getProvinsiList($pdo);
$komoditasList = getKomoditasList($pdo);
$wisataList    = getWisataList($pdo);
$kulinerList   = getKulinerList($pdo);
$totalProvinsi  = count($provinsiList);
$totalKabupaten = countKabupaten($pdo);

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Container utama -->
<div class="container-fluid px-4 py-3">
<?php
include __DIR__ . '/sections/beranda.php';
include __DIR__ . '/sections/peta-gis.php';
include __DIR__ . '/sections/detail.php';
include __DIR__ . '/sections/komoditas.php';
include __DIR__ . '/sections/pariwisata.php';
?>
</div>

<?php
include __DIR__ . '/includes/modals.php';
include __DIR__ . '/includes/footer.php';
include __DIR__ . '/includes/scripts.php';