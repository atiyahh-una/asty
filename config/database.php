<?php
/**
 * Koneksi database (PDO) - default XAMPP:
 * host localhost, user root, password kosong.
 * Ubah nilai di bawah jika setting MySQL kamu berbeda.
 */
const DB_HOST = 'localhost';
const DB_PORT = 3306;
const DB_NAME = 'petakomo_petakomoditas';
const DB_USER = 'astiyyiah';      // ← ganti dengan pengguna database kamu
const DB_PASS = 'NPM976564330376';      // ← ganti dengan password pengguna itu

function getConnection(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $ex) {
        http_response_code(500);
        exit('Koneksi database gagal. Pastikan MySQL di XAMPP sudah Start dan database '
            . '"' . DB_NAME . '" sudah diimpor. Detail: ' . htmlspecialchars($ex->getMessage()));
    }

    return $pdo;
}
