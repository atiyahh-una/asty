<?php
/**
 * Pembuatan akun admin PERTAMA. Hanya bisa dipakai saat tabel admin masih kosong.
 * Setelah akun dibuat, HAPUS file ini dari server.
 */
require __DIR__ . '/../includes/admin_bootstrap.php';

$pdo = getConnection();
$pdo->exec('CREATE TABLE IF NOT EXISTS admin (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username      VARCHAR(30)  NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_admin_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

if ((int)$pdo->query('SELECT COUNT(*) FROM admin')->fetchColumn() > 0) {
    http_response_code(403);
    exit('Akun admin sudah ada. Hapus file setup.php, lalu <a href="login.php">login di sini</a>.');
}

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm  = (string)($_POST['confirm'] ?? '');

    if (!preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $username)) {
        $errors[] = 'Username 3-30 karakter: huruf, angka, titik, garis bawah, atau strip.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password minimal 8 karakter.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Konfirmasi password tidak sama.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO admin (username, password_hash) VALUES (:u, :h)');
        $stmt->execute([':u' => $username, ':h' => password_hash($password, PASSWORD_DEFAULT)]);
        flash('success', 'Akun admin dibuat. Silakan login, lalu hapus file admin/setup.php.');
        header('Location: login.php');
        exit;
    }
}

$pageTitle = 'Buat Akun Admin';
$showNav = false;
include __DIR__ . '/../includes/admin_header.php';
?>
<div class="row justify-content-center mt-5"><div class="col-md-5">
    <div class="card shadow-sm"><div class="card-body p-4">
        <h4 class="fw-bold mb-1">Buat Akun Admin</h4>
        <p class="text-muted small">Langkah satu kali. Kamu yang menentukan username dan password.</p>
        <?php foreach ($errors as $err): ?><div class="alert alert-danger py-2 small"><?= e($err) ?></div><?php endforeach; ?>
        <form method="post" autocomplete="off">
            <?= csrfField() ?>
            <div class="mb-3"><label class="form-label">Username</label>
                <input class="form-control" name="username" value="<?= e($username) ?>" required></div>
            <div class="mb-3"><label class="form-label">Password (min. 8 karakter)</label>
                <input type="password" class="form-control" name="password" required></div>
            <div class="mb-3"><label class="form-label">Ulangi Password</label>
                <input type="password" class="form-control" name="confirm" required></div>
            <button class="btn btn-primary w-100">Buat Akun</button>
        </form>
    </div></div>
</div></div>
<?php include __DIR__ . '/../includes/admin_footer.php';