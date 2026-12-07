<?php
require __DIR__ . '/../includes/admin_bootstrap.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}
verifyCsrf();

$ent = currentEntity();
$id = (int)($_POST['id'] ?? 0);

if (!($ent['can_delete'] ?? true)) {
    flash('warning', 'Data ' . $ent['singular'] . ' tidak bisa dihapus dari admin.');
    header('Location: daftar.php?e=' . urlencode($ent['key']));
    exit;
}

if ($id > 0) {
    $stmt = getConnection()->prepare("DELETE FROM {$ent['table']} WHERE id = :id");
    $stmt->execute([':id' => $id]);
    flash($stmt->rowCount() ? 'success' : 'warning', $stmt->rowCount() ? ucfirst($ent['singular']) . ' berhasil dihapus.' : 'Data tidak ditemukan.');
} else {
    flash('warning', 'ID tidak valid.');
}

header('Location: daftar.php?e=' . urlencode($ent['key']));
exit;