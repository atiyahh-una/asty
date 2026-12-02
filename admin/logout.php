<?php
require __DIR__ . '/../includes/admin_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $_SESSION = [];
    session_destroy();
}
header('Location: login.php');
exit;