<?php
require __DIR__ . '/../includes/admin_bootstrap.php';
requireLogin();

$pdo = getConnection();
$pageTitle = 'Dashboard';
include __DIR__ . '/../includes/admin_header.php';
?>
<h3 class="fw-bold mb-1">Dashboard Admin</h3>
<p class="text-muted">Kelola data yang tampil di situs PetaKomoditas.</p>
<div class="row g-3">
<?php foreach (crudEntities() as $key => $ent):
    $total = (int)$pdo->query("SELECT COUNT(*) FROM {$ent['table']}")->fetchColumn(); ?>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-muted small"><?= e($ent['title']) ?></div>
            <div class="display-6 fw-bold"><?= $total ?></div>
            <a class="btn btn-sm btn-outline-primary mt-2" href="daftar.php?e=<?= e($key) ?>">Kelola</a>
            <?php if ($ent['can_add'] ?? true): ?>
            <a class="btn btn-sm btn-primary mt-2" href="form.php?e=<?= e($key) ?>">+ Tambah</a>
            <?php endif; ?>
        </div></div>
    </div>
<?php endforeach; ?>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php';