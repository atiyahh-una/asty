<?php
/**
 * Definisi tabel yang bisa dikelola admin.
 * Menambah tabel baru cukup menambah satu blok di sini.
 */

function crudEntities(): array
{
    return [
        'komoditas' => [
            'table' => 'komoditas', 'title' => 'Komoditas', 'singular' => 'komoditas',
            'help' => 'Komoditas unggulan yang tampil di halaman Komoditas: nama, kategori, produksi, sentra, dan foto.',
            'search' => 'nama', 'list' => ['nama', 'kategori', 'produksi', 'sentra'],
            'fields' => [
                ['name' => 'nama',     'label' => 'Nama',     'type' => 'text', 'required' => true, 'max' => 120],
                ['name' => 'kategori', 'label' => 'Kategori', 'type' => 'select', 'required' => true,
                    'options' => ['Pertanian', 'Perkebunan', 'Peternakan', 'Perikanan']],
                ['name' => 'produksi', 'label' => 'Produksi', 'type' => 'text', 'max' => 60, 'hint' => 'Contoh: 120 Ribu Ton'],
                ['name' => 'sentra',   'label' => 'Sentra',   'type' => 'text', 'max' => 255, 'hint' => 'Contoh: Riau, Sumut, Sumsel'],
                ['name' => 'foto',     'label' => 'URL Foto', 'type' => 'url', 'hint' => 'Tempel tautan langsung ke file gambar (klik kanan gambar, lalu Copy image address). Pratinjau muncul di bawah.'],
            ],
        ],
        'wisata' => [
            'table' => 'wisata', 'title' => 'Wisata', 'singular' => 'wisata',
            'help' => 'Kartu di halaman Wisata & Kuliner (tab Destinasi Wisata). Pilih provinsi dan kabupaten/kota (opsional), lalu isi tautan foto dan koordinat Google Maps.',
            'search' => 'nama', 'list' => ['nama', 'provinsi_id', 'kabupaten_id', 'kategori', 'rating'],
            'fields' => [
                ['name' => 'nama',        'label' => 'Nama',      'type' => 'text', 'required' => true, 'max' => 150],
                ['name' => 'provinsi_id', 'label' => 'Provinsi',  'type' => 'provinsi', 'required' => true],
                ['name' => 'kabupaten_id', 'label' => 'Kabupaten/Kota', 'type' => 'kabupaten', 'hint' => 'Opsional. Harus berada di provinsi yang dipilih.'],
                ['name' => 'kategori',    'label' => 'Kategori',  'type' => 'text', 'required' => true, 'max' => 50, 'hint' => 'Contoh: Alam, Budaya, Pantai'],
                ['name' => 'rating',      'label' => 'Rating',    'type' => 'number', 'min' => 0, 'max' => 5, 'step' => '0.1'],
                ['name' => 'deskripsi',   'label' => 'Deskripsi', 'type' => 'textarea', 'max' => 2000],
                ['name' => 'foto',        'label' => 'URL Foto',  'type' => 'url', 'hint' => 'Tempel tautan langsung ke file gambar (klik kanan gambar, lalu Copy image address). Pratinjau muncul di bawah.'],
                ['name' => 'lat',         'label' => 'Latitude (Google Maps)',  'type' => 'number', 'min' => -90, 'max' => 90, 'step' => 'any',
                    'hint' => 'Opsional. Kosongkan lat/lng: tombol Maps mencari berdasarkan nama tempat.'],
                ['name' => 'lng',         'label' => 'Longitude (Google Maps)', 'type' => 'number', 'min' => -180, 'max' => 180, 'step' => 'any'],
            ],
        ],
        'kuliner' => [
            'table' => 'kuliner', 'title' => 'Kuliner', 'singular' => 'kuliner',
            'help' => 'Kartu di halaman Wisata & Kuliner (tab Kuliner Khas). Pilih provinsi dan kabupaten/kota (opsional), lalu isi tautan foto dan koordinat Google Maps.',
            'search' => 'nama', 'list' => ['nama', 'provinsi_id', 'kabupaten_id', 'asal'],
            'fields' => [
                ['name' => 'nama',        'label' => 'Nama',      'type' => 'text', 'required' => true, 'max' => 150],
                ['name' => 'provinsi_id', 'label' => 'Provinsi',  'type' => 'provinsi', 'required' => true],
                ['name' => 'kabupaten_id', 'label' => 'Kabupaten/Kota', 'type' => 'kabupaten', 'hint' => 'Opsional. Harus berada di provinsi yang dipilih.'],
                ['name' => 'asal',        'label' => 'Asal',      'type' => 'text', 'max' => 100, 'hint' => 'Contoh: Palembang'],
                ['name' => 'deskripsi',   'label' => 'Deskripsi', 'type' => 'textarea', 'max' => 2000],
                ['name' => 'foto',        'label' => 'URL Foto',  'type' => 'url', 'hint' => 'Tempel tautan langsung ke file gambar (klik kanan gambar, lalu Copy image address). Pratinjau muncul di bawah.'],
                ['name' => 'lat',         'label' => 'Latitude (Google Maps)',  'type' => 'number', 'min' => -90, 'max' => 90, 'step' => 'any',
                    'hint' => 'Opsional. Kosongkan lat/lng: tombol Maps mencari berdasarkan nama tempat.'],
                ['name' => 'lng',         'label' => 'Longitude (Google Maps)', 'type' => 'number', 'min' => -180, 'max' => 180, 'step' => 'any'],
            ],
        ],
        'lokasi_peta' => [
            'table' => 'lokasi_peta', 'title' => 'Titik Peta', 'singular' => 'titik peta',
            'help' => 'Titik (marker) di peta interaktif. Koordinat latitude dan longitude wajib diisi.',
            'search' => 'nama', 'list' => ['nama', 'kategori', 'wilayah', 'provinsi_id'],
            'fields' => [
                ['name' => 'nama',        'label' => 'Nama Tempat', 'type' => 'text', 'required' => true, 'max' => 180],
                ['name' => 'kategori',    'label' => 'Kategori',    'type' => 'select', 'required' => true, 'options' => ['wisata', 'kuliner']],
                ['name' => 'provinsi_id', 'label' => 'Provinsi',    'type' => 'provinsi', 'required' => true],
                ['name' => 'wilayah',     'label' => 'Wilayah',     'type' => 'text', 'required' => true, 'max' => 120, 'hint' => 'Contoh: Kabupaten Bintan'],
                ['name' => 'lat',         'label' => 'Latitude',    'type' => 'number', 'required' => true, 'min' => -90, 'max' => 90, 'step' => 'any', 'hint' => 'Contoh: 1.012881'],
                ['name' => 'lng',         'label' => 'Longitude',   'type' => 'number', 'required' => true, 'min' => -180, 'max' => 180, 'step' => 'any', 'hint' => 'Contoh: 104.381459'],
                ['name' => 'foto',        'label' => 'URL Foto',    'type' => 'url', 'hint' => 'Tempel tautan langsung ke file gambar (klik kanan gambar, lalu Copy image address). Pratinjau muncul di bawah.'],
            ],
        ],
        'provinsi' => [
            'table' => 'provinsi', 'title' => 'Provinsi', 'singular' => 'provinsi',
            'help' => 'Profil 10 provinsi (luas, penduduk, IPM, komoditas, wisata, foto). Hanya bisa diedit, tidak bisa ditambah atau dihapus.',
            'search' => 'nama', 'list' => ['nama', 'luas', 'penduduk', 'ipm'],
            'can_add' => false, 'can_delete' => false,   // 10 provinsi tetap; hapus akan ikut menghapus data turunannya
            'fields' => [
                ['name' => 'nama',            'label' => 'Nama Provinsi',    'type' => 'text', 'required' => true, 'max' => 80],
                ['name' => 'lat',             'label' => 'Latitude',         'type' => 'number', 'required' => true, 'min' => -90, 'max' => 90, 'step' => 'any'],
                ['name' => 'lng',             'label' => 'Longitude',        'type' => 'number', 'required' => true, 'min' => -180, 'max' => 180, 'step' => 'any'],
                ['name' => 'luas',            'label' => 'Luas',             'type' => 'text', 'max' => 30, 'hint' => 'Contoh: 49.026 km²'],
                ['name' => 'penduduk',        'label' => 'Penduduk',         'type' => 'text', 'max' => 40, 'hint' => 'Contoh: 5.45 Juta Jiwa'],
                ['name' => 'ipm',             'label' => 'IPM',              'type' => 'number', 'min' => 0, 'max' => 100, 'step' => '0.01'],
                ['name' => 'pdrb',            'label' => 'PDRB',             'type' => 'text', 'max' => 40],
                ['name' => 'komoditas_utama', 'label' => 'Komoditas Utama',  'type' => 'text', 'max' => 255],
                ['name' => 'wisata_unggulan', 'label' => 'Wisata Unggulan',  'type' => 'text', 'max' => 255],
                ['name' => 'foto',            'label' => 'URL Foto',         'type' => 'url', 'hint' => 'Tempel tautan langsung ke file gambar (klik kanan gambar, lalu Copy image address). Pratinjau muncul di bawah.'],
            ],
        ],
        'kabupaten' => [
            'table' => 'kabupaten', 'title' => 'Kabupaten/Kota', 'singular' => 'kabupaten/kota',
            'help' => 'Daftar kabupaten/kota per provinsi. Dipakai untuk filter dan angka jumlah di beranda.',
            'search' => 'nama', 'list' => ['nama', 'jenis', 'provinsi_id'],
            'fields' => [
                ['name' => 'nama',        'label' => 'Nama',     'type' => 'text', 'required' => true, 'max' => 100, 'hint' => 'Tanpa kata "Kabupaten"/"Kota", contoh: Bintan'],
                ['name' => 'jenis',       'label' => 'Jenis',    'type' => 'select', 'required' => true, 'options' => ['kabupaten', 'kota']],
                ['name' => 'provinsi_id', 'label' => 'Provinsi', 'type' => 'provinsi', 'required' => true],
            ],
        ],
    ];
}

function entityHasKabupaten(array $entity): bool
{
    foreach ($entity['fields'] as $f) {
        if ($f['type'] === 'kabupaten') {
            return true;
        }
    }
    return false;
}

function entityHasProvinsi(array $entity): bool
{
    foreach ($entity['fields'] as $f) {
        if ($f['type'] === 'provinsi') {
            return true;
        }
    }
    return false;
}

/** Ambil entitas dari parameter ?e=... (404 jika tidak dikenal). */
function currentEntity(): array
{
    $all = crudEntities();
    $key = (string)($_GET['e'] ?? $_POST['e'] ?? '');
    if (!isset($all[$key])) {
        http_response_code(404);
        exit('Data tidak dikenal.');
    }
    $entity = $all[$key];
    if (($entity['table'] ?? null) !== $key || empty($entity['fields']) || empty($entity['list'])) {
        http_response_code(500);
        exit('Pengaturan "' . htmlspecialchars($key) . '" di includes/crud_config.php tidak lengkap atau tidak cocok. '
            . 'Ganti file itu dengan versi terbaru.');
    }
    return ['key' => $key] + $entity;
}