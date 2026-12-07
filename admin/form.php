<?php
require __DIR__ . '/../includes/admin_bootstrap.php';
requireLogin();

$pdo = getConnection();
$ent = currentEntity();
$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : null);
$id = $id ?: null;

if ($id === null && !($ent['can_add'] ?? true)) {
    flash('warning', 'Data ' . $ent['singular'] . ' tidak bisa ditambah dari admin, hanya bisa diedit.');
    header('Location: daftar.php?e=' . urlencode($ent['key']));
    exit;
}

$values = [];
$errors = [];

if ($id !== null) {
    $stmt = $pdo->prepare("SELECT * FROM {$ent['table']} WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if (!$row) {
        flash('danger', 'Data tidak ditemukan.');
        header('Location: daftar.php?e=' . urlencode($ent['key']));
        exit;
    }
    $values = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    [$clean, $errors] = validateInput($pdo, $ent, $_POST);
    $values = $clean;

    if (!$errors) {
        try {
            saveRow($pdo, $ent, $clean, $id);
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {      // duplikat / relasi tidak valid
                $errors['_form'] = 'Data dengan isian yang sama sudah ada.';
            } else {
                throw $ex;
            }
        }
    }

    if (!$errors) {
        flash('success', ucfirst($ent['singular']) . ($id === null ? ' berhasil ditambahkan.' : ' berhasil diperbarui.'));
        header('Location: daftar.php?e=' . urlencode($ent['key']));
        exit;
    }
}

$provinsi = provinsiChoices($pdo);
$kabupatenGrup = entityHasKabupaten($ent) ? kabupatenChoices($pdo) : [];
$pageTitle = ($id === null ? 'Tambah ' : 'Edit ') . $ent['title'];
include __DIR__ . '/../includes/admin_header.php';
?>
<h3 class="fw-bold mb-1"><?= e($pageTitle) ?></h3>
<?php if (!empty($ent['help'])): ?><p class="text-muted"><?= e($ent['help']) ?></p><?php endif; ?>
<div class="card shadow-sm"><div class="card-body">
<form method="post" novalidate>
    <?php if (!empty($errors['_form'])): ?><div class="alert alert-danger py-2"><?= e($errors['_form']) ?></div><?php endif; ?>
    <?= csrfField() ?>
    <input type="hidden" name="e" value="<?= e($ent['key']) ?>">
    <?php if ($id !== null): ?><input type="hidden" name="id" value="<?= (int)$id ?>"><?php endif; ?>

    <?php foreach ($ent['fields'] as $f):
        $n = $f['name']; $v = $values[$n] ?? ''; $err = $errors[$n] ?? null;
        $cls = 'form-control' . ($err ? ' is-invalid' : ''); ?>
        <div class="mb-3">
            <label class="form-label fw-semibold" for="f_<?= e($n) ?>"><?= e($f['label']) ?><?= !empty($f['required']) ? ' <span class="text-danger">*</span>' : '' ?></label>

            <?php if ($f['type'] === 'textarea'): ?>
                <textarea id="f_<?= e($n) ?>" name="<?= e($n) ?>" rows="3" class="<?= $cls ?>"><?= e($v) ?></textarea>

            <?php elseif ($f['type'] === 'select'): ?>
                <select id="f_<?= e($n) ?>" name="<?= e($n) ?>" class="form-select<?= $err ? ' is-invalid' : '' ?>">
                    <option value="">-- Pilih --</option>
                    <?php foreach ($f['options'] as $opt): ?>
                        <option value="<?= e($opt) ?>" <?= (string)$v === $opt ? 'selected' : '' ?>><?= e(ucfirst($opt)) ?></option>
                    <?php endforeach; ?>
                </select>

            <?php elseif ($f['type'] === 'provinsi'): ?>
                <select id="f_<?= e($n) ?>" name="<?= e($n) ?>" class="form-select<?= $err ? ' is-invalid' : '' ?>">
                    <option value="">-- Pilih Provinsi --</option>
                    <?php foreach ($provinsi as $p): ?>
                        <option value="<?= (int)$p['id'] ?>" <?= (string)$v === (string)$p['id'] ? 'selected' : '' ?>><?= e($p['nama']) ?></option>
                    <?php endforeach; ?>
                </select>

            <?php elseif ($f['type'] === 'kabupaten'): ?>
                <select id="f_<?= e($n) ?>" name="<?= e($n) ?>" class="form-select<?= $err ? ' is-invalid' : '' ?>">
                    <option value="">-- Tidak dipilih --</option>
                    <?php foreach ($kabupatenGrup as $namaProv => $items): ?>
                        <optgroup label="<?= e($namaProv) ?>">
                        <?php foreach ($items as $it): ?>
                            <option value="<?= (int)$it['id'] ?>" <?= (string)$v === (string)$it['id'] ? 'selected' : '' ?>><?= e($it['label']) ?></option>
                        <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>

            <?php elseif ($f['type'] === 'number'): ?>
                <input type="number" id="f_<?= e($n) ?>" name="<?= e($n) ?>" value="<?= e($v) ?>" class="<?= $cls ?>"
                       step="<?= e($f['step'] ?? '1') ?>" min="<?= e($f['min'] ?? '') ?>" max="<?= e($f['max'] ?? '') ?>">

            <?php else: ?>
                <input type="<?= $f['type'] === 'url' ? 'url' : 'text' ?>" id="f_<?= e($n) ?>" name="<?= e($n) ?>"
                       value="<?= e($v) ?>" class="<?= $cls ?>" <?= isset($f['max']) ? 'maxlength="' . (int)$f['max'] . '"' : '' ?>>
            <?php endif; ?>

            <?php if ($n === 'foto'): ?>
                <div class="mt-2">
                    <img id="prevFoto" alt="Pratinjau foto" class="rounded border d-none" style="max-height:150px" referrerpolicy="no-referrer">
                    <div id="prevMsg" class="form-text"></div>
                </div>
            <?php endif; ?>

            <?php if ($err): ?><div class="invalid-feedback d-block"><?= e($err) ?></div>
            <?php elseif (!empty($f['hint'])): ?><div class="form-text"><?= e($f['hint']) ?></div><?php endif; ?>
        </div>
    <?php endforeach; ?>

    <div class="d-flex gap-2">
        <button class="btn btn-primary">Simpan</button>
        <a class="btn btn-outline-secondary" href="daftar.php?e=<?= e($ent['key']) ?>">Batal</a>
    </div>
</form>
</div></div>

<script>
// Pratinjau foto: memberi tahu apakah tautan benar-benar bisa dimuat sebagai gambar
(function () {
    const input = document.getElementById('f_foto');
    const img = document.getElementById('prevFoto');
    const msg = document.getElementById('prevMsg');
    if (!input || !img) return;

    function tampilkan() {
        const url = input.value.trim();
        img.classList.add('d-none');
        msg.textContent = '';
        if (!url) return;
        msg.textContent = 'Memuat pratinjau...';
        img.onload = function () { img.classList.remove('d-none'); msg.textContent = 'Gambar berhasil dimuat.'; };
        img.onerror = function () {
            img.classList.add('d-none');
            msg.textContent = 'Gambar tidak bisa dimuat dari alamat ini. Pastikan tautan langsung ke file gambar.';
        };
        img.src = url;
    }
    input.addEventListener('change', tampilkan);
    input.addEventListener('blur', tampilkan);
    tampilkan();
})();
</script>
<?php include __DIR__ . '/../includes/admin_footer.php';