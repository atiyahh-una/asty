<?php
/** Variabel: $pageTitle (string), $showNav (bool, default true). */
$showNav = $showNav ?? true;
$flash = popFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin') ?> - Admin PetaKomoditas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<?php if ($showNav): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-shield-lock text-warning me-1"></i>Admin PetaKomoditas</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav me-auto">
                <?php /* variabel khusus menu: jangan memakai $ent/$key milik halaman */ ?>
                <?php foreach (crudEntities() as $navKey => $navEnt): ?>
                    <li class="nav-item"><a class="nav-link" href="daftar.php?e=<?= e($navKey) ?>"><?= e($navEnt['title']) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <span class="navbar-text me-3 small"><i class="bi bi-person-circle me-1"></i><?= e($_SESSION['admin_user'] ?? '') ?></span>
            <a class="btn btn-outline-light btn-sm me-2" href="../index.php" target="_blank">Lihat Situs</a>
            <form method="post" action="logout.php" class="d-inline"><?= csrfField() ?><button class="btn btn-warning btn-sm">Logout</button></form>
        </div>
    </div>
</nav>
<?php endif; ?>
<div class="container pb-5">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show">
        <?= e($flash['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>