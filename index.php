<?php
// Selalu tampilkan nama file di alamat browser: /peta_komoditas/ -> /peta_komoditas/index.php
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
if (substr($path, -1) === '/') {
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: index.php' . ($qs !== '' ? '?' . $qs : ''), true, 302);
    exit;
}

require __DIR__ . '/includes/app_init.php';

$activePage = 'beranda';

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="container-fluid px-4 py-3">
<?php include __DIR__ . '/sections/beranda.php'; ?>
</div>

<?php include __DIR__ . '/includes/layout_end.php';