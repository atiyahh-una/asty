<?php
require __DIR__ . '/../includes/admin_bootstrap.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$pdo = getConnection();
try {
    $adaAdmin = (int)$pdo->query('SELECT COUNT(*) FROM admin')->fetchColumn() > 0;
} catch (PDOException $ex) {
    $adaAdmin = false;   // tabel admin belum dibuat
}
if (!$adaAdmin) {
    header('Location: setup.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    if (($_SESSION['lock_until'] ?? 0) > time()) {
        $error = 'Terlalu banyak percobaan. Coba lagi dalam ' . ($_SESSION['lock_until'] - time()) . ' detik.';
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admin WHERE username = :u');
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch();

        $hash = $user['password_hash'] ?? '$2y$10$invalidinvalidinvalidinvalidinvalidinvalidinvalidinvalidinv';
        if ($user && password_verify($password, $hash)) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = (int)$user['id'];
            $_SESSION['admin_user'] = $user['username'];
            unset($_SESSION['fails'], $_SESSION['lock_until']);
            header('Location: index.php');
            exit;
        }

        $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
        if ($_SESSION['fails'] >= 5) {
            $_SESSION['lock_until'] = time() + 30;
            $_SESSION['fails'] = 0;
        }
        $error = 'Username atau password salah.';
    }
}

$pageTitle = 'Login';
$showNav = false;
include __DIR__ . '/../includes/admin_header.php';
?>
<div class="row justify-content-center mt-5"><div class="col-md-4">
    <div class="card shadow-sm"><div class="card-body p-4">
        <h4 class="fw-bold mb-3"><i class="bi bi-shield-lock text-primary me-2"></i>Login Admin</h4>
        <?php if ($error): ?><div class="alert alert-danger py-2 small"><?= e($error) ?></div><?php endif; ?>
        <form method="post" autocomplete="off">
            <?= csrfField() ?>
            <div class="mb-3"><label class="form-label">Username</label>
                <input class="form-control" name="username" value="<?= e($username) ?>" required autofocus></div>
            <div class="mb-3"><label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" required></div>
            <button class="btn btn-primary w-100">Masuk</button>
        </form>
    </div></div>
    <p class="text-center mt-3"><a href="../index.php" class="small text-muted">&larr; Kembali ke situs</a></p>
</div></div>
<?php include __DIR__ . '/../includes/admin_footer.php';