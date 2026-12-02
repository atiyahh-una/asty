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
            'search' => 'nama', 'list' => ['nama', 'kategori', 'produksi', 'sentra'],
            'fields' => [
                ['name' => 'nama',     'label' => 'Nama',     'type' => 'text', 'required' => true, 'max' => 120],
                ['name' => 'kategori', 'label' => 'Kategori', 'type' => 'select', 'required' => true,
                    'options' => ['Pertanian', 'Perkebunan', 'Peternakan', 'Perikanan']],
                ['name' => 'produksi', 'label' => 'Produksi', 'type' => 'text', 'max' => 60, 'hint' => 'Contoh: 120 Ribu Ton'],
                ['name' => 'sentra',   'label' => 'Sentra',   'type' => 'text', 'max' => 255, 'hint' => 'Contoh: Riau, Sumut, Sumsel'],
                ['name' => 'foto',     'label' => 'URL Foto', 'type' => 'url'],
            ],
        ],
        'wisata' => [
            'table' => 'wisata', 'title' => 'Wisata', 'singular' => 'wisata',
            'search' => 'nama', 'list' => ['nama', 'provinsi_id', 'kategori', 'rating'],
            'fields' => [
                ['name' => 'nama',        'label' => 'Nama',      'type' => 'text', 'required' => true, 'max' => 150],
                ['name' => 'provinsi_id', 'label' => 'Provinsi',  'type' => 'provinsi', 'required' => true],
                ['name' => 'kategori',    'label' => 'Kategori',  'type' => 'text', 'required' => true, 'max' => 50, 'hint' => 'Contoh: Alam, Budaya, Pantai'],
                ['name' => 'rating',      'label' => 'Rating',    'type' => 'number', 'min' => 0, 'max' => 5, 'step' => '0.1'],
                ['name' => 'deskripsi',   'label' => 'Deskripsi', 'type' => 'textarea', 'max' => 2000],
                ['name' => 'foto',        'label' => 'URL Foto',  'type' => 'url'],
            ],
        ],
        'kuliner' => [
            'table' => 'kuliner', 'title' => 'Kuliner', 'singular' => 'kuliner',
            'search' => 'nama', 'list' => ['nama', 'provinsi_id', 'asal'],
            'fields' => [
                ['name' => 'nama',        'label' => 'Nama',      'type' => 'text', 'required' => true, 'max' => 150],
                ['name' => 'provinsi_id', 'label' => 'Provinsi',  'type' => 'provinsi', 'required' => true],
                ['name' => 'asal',        'label' => 'Asal',      'type' => 'text', 'max' => 100, 'hint' => 'Contoh: Palembang'],
                ['name' => 'deskripsi',   'label' => 'Deskripsi', 'type' => 'textarea', 'max' => 2000],
                ['name' => 'foto',        'label' => 'URL Foto',  'type' => 'url'],
            ],
        ],
        'lokasi_peta' => [
            'table' => 'lokasi_peta', 'title' => 'Titik Peta', 'singular' => 'titik peta',
            'search' => 'nama', 'list' => ['nama', 'kategori', 'wilayah', 'provinsi_id'],
            'fields' => [
                ['name' => 'nama',        'label' => 'Nama Tempat', 'type' => 'text', 'required' => true, 'max' => 180],
                ['name' => 'kategori',    'label' => 'Kategori',    'type' => 'select', 'required' => true, 'options' => ['wisata', 'kuliner']],
                ['name' => 'provinsi_id', 'label' => 'Provinsi',    'type' => 'provinsi', 'required' => true],
                ['name' => 'wilayah',     'label' => 'Wilayah',     'type' => 'text', 'required' => true, 'max' => 120, 'hint' => 'Contoh: Kabupaten Bintan'],
                ['name' => 'lat',         'label' => 'Latitude',    'type' => 'number', 'required' => true, 'min' => -90, 'max' => 90, 'step' => 'any', 'hint' => 'Contoh: 1.012881'],
                ['name' => 'lng',         'label' => 'Longitude',   'type' => 'number', 'required' => true, 'min' => -180, 'max' => 180, 'step' => 'any', 'hint' => 'Contoh: 104.381459'],
                ['name' => 'foto',        'label' => 'URL Foto',    'type' => 'url'],
            ],
        ],
    ];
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
    return ['key' => $key] + $all[$key];
}