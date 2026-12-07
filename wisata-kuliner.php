<?php
require __DIR__ . '/includes/app_init.php';

$pageTitle  = 'Wisata & Kuliner';
$activePage = 'pariwisata';

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="container-fluid px-4 py-3">
<?php include __DIR__ . '/sections/pariwisata.php'; ?>
</div>

<?php include __DIR__ . '/includes/layout_end.php';