<?php
require __DIR__ . '/includes/app_init.php';

$id = (int)($_GET['id'] ?? 0);
$prov = null;
foreach ($provinsiList as $p) {
    if ($p['id'] === $id) {
        $prov = $p;
        break;
    }
}

$pageTitle  = $prov ? 'Provinsi ' . $prov['nama'] : 'Provinsi tidak ditemukan';
$activePage = 'peta';

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="container-fluid px-4 py-3">
<?php if ($prov): ?>
<?php include __DIR__ . '/sections/detail.php'; ?>
<?php else: ?>
    <div class="alert alert-warning mt-4">Provinsi tidak ditemukan. <a href="index.php">Kembali ke Beranda</a></div>
<?php endif; ?>
</div>

<?php if ($prov): ?>
<script>window.DETAIL_PROVINSI_NAMA = <?= jsonForScript($prov['nama']) ?>;</script>
<?php endif; ?>

<?php include __DIR__ . '/includes/layout_end.php';