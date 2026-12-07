<?php
require __DIR__ . '/../includes/admin_bootstrap.php';
requireLogin();

$pdo = getConnection();
$ent = currentEntity();
$labels = fieldLabels($ent);
$hasFoto = in_array('foto', array_column($ent['fields'], 'name'), true);

$q = trim((string)($_GET['q'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;

$from = "FROM {$ent['table']} t" . (entityHasProvinsi($ent) ? ' LEFT JOIN provinsi p ON p.id = t.provinsi_id' : '')
      . (entityHasKabupaten($ent) ? ' LEFT JOIN kabupaten kb ON kb.id = t.kabupaten_id' : '');
$where = '';
$params = [];
if ($q !== '') {
    $where = " WHERE t.{$ent['search']} LIKE :q";
    $params[':q'] = '%' . $q . '%';
}

$stmt = $pdo->prepare("SELECT COUNT(*) $from$where");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;

$select = 't.*' . (entityHasProvinsi($ent) ? ', p.nama AS provinsi_nama' : '')
        . (entityHasKabupaten($ent) ? ', kb.nama AS kabupaten_nama' : '');
$stmt = $pdo->prepare("SELECT $select $from$where ORDER BY t.id DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$rows = $stmt->fetchAll();

$pageTitle = $ent['title'];
include __DIR__ . '/../includes/admin_header.php';
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h3 class="fw-bold mb-0"><?= e($ent['title']) ?> <span class="badge bg-secondary fs-6"><?= $total ?></span></h3>
        <?php if (!empty($ent['help'])): ?><div class="text-muted small mt-1"><?= e($ent['help']) ?></div><?php endif; ?>
    </div>
    <div class="d-flex gap-2">
        <form class="d-flex gap-2" method="get">
            <input type="hidden" name="e" value="<?= e($ent['key']) ?>">
            <input class="form-control form-control-sm" name="q" value="<?= e($q) ?>" placeholder="Cari nama...">
            <button class="btn btn-outline-secondary btn-sm">Cari</button>
        </form>
        <?php if ($ent['can_add'] ?? true): ?>
        <a class="btn btn-primary btn-sm" href="form.php?e=<?= e($ent['key']) ?>">+ Tambah</a>
        <?php endif; ?>
    </div>
</div>

<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0 small">
    <thead class="table-dark"><tr>
        <th>ID</th>
        <?php foreach ($ent['list'] as $col): ?><th><?= e($labels[$col]) ?></th><?php endforeach; ?>
        <?php if ($hasFoto): ?><th>Foto</th><?php endif; ?>
        <th class="text-end">Aksi</th>
    </tr></thead>
    <tbody>
    <?php if (!$rows): ?>
        <tr><td colspan="<?= count($ent['list']) + 2 + ($hasFoto ? 1 : 0) ?>" class="text-center text-muted py-4">Belum ada data.</td></tr>
    <?php endif; ?>
    <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= (int)$r['id'] ?></td>
            <?php foreach ($ent['list'] as $col):
                $val = $col === 'provinsi_id' ? ($r['provinsi_nama'] ?? '')
                     : ($col === 'kabupaten_id' ? ($r['kabupaten_nama'] ?? '-') : ($r[$col] ?? '')); ?>
                <td><?= e(mb_strimwidth((string)$val, 0, 60, '...')) ?></td>
            <?php endforeach; ?>
            <?php if ($hasFoto): ?>
            <td>
                <?php if (!empty($r['foto'])): ?>
                    <img src="<?= e($r['foto']) ?>" alt="" width="48" height="48" loading="lazy" referrerpolicy="no-referrer"
                         style="object-fit:cover;border-radius:6px"
                         onerror="this.replaceWith(Object.assign(document.createElement('span'),{className:'text-danger small',textContent:'gagal'}))">
                <?php else: ?><span class="text-muted">-</span><?php endif; ?>
            </td>
            <?php endif; ?>
            <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="form.php?e=<?= e($ent['key']) ?>&id=<?= (int)$r['id'] ?>">Edit</a>
                <?php if ($ent['can_delete'] ?? true): ?>
                <form method="post" action="hapus.php" class="d-inline"
                      onsubmit="return confirm('Hapus data ini? Tindakan tidak bisa dibatalkan.');">
                    <?= csrfField() ?>
                    <input type="hidden" name="e" value="<?= e($ent['key']) ?>">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div></div>

<?php if ($pages > 1): ?>
<nav class="mt-3"><ul class="pagination pagination-sm justify-content-center">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
            <a class="page-link" href="?e=<?= e($ent['key']) ?>&q=<?= urlencode($q) ?>&page=<?= $i ?>"><?= $i ?></a>
        </li>
    <?php endfor; ?>
</ul></nav>
<?php endif; ?>
<?php include __DIR__ . '/../includes/admin_footer.php';