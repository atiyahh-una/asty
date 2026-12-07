<?php
/** Inisialisasi bersama untuk semua halaman publik: koneksi + data dari MySQL. */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

$pdo = getConnection();

$provinsiList   = getProvinsiList($pdo);
$komoditasList  = getKomoditasList($pdo);
$wisataList     = getWisataList($pdo);
$kulinerList    = getKulinerList($pdo);
$kabupatenList  = getKabupatenList($pdo);
$totalProvinsi  = count($provinsiList);
$totalKabupaten = countKabupaten($pdo);