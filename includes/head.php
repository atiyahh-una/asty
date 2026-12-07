<?php /* Variabel opsional: $pageTitle (string), $headExtra (HTML tambahan di <head>) */ ?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' - PetaKomoditas Sumatera' : 'PetaKomoditas - Portal Informasi Geografis & Potensi Pulau Sumatera' ?></title>
    <script>try { if (localStorage.getItem('tema') === 'dark') document.documentElement.setAttribute('data-bs-theme', 'dark'); } catch (e) {}</script>

    <!-- Bootstrap 5.3 & ikon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="stylesheet" href="assets/css/style.css">
<?= $headExtra ?? '' ?>
</head>
<body>