<?php
/** Fungsi bantu: query data & helper tampilan. */

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** JSON aman untuk disisipkan di dalam tag <script>. */
function jsonForScript($data): string
{
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

/** Provinsi + daftar kabupaten/kota (bentuk sama dengan data JS lama). */
function getProvinsiList(PDO $pdo): array
{
    $provinsi = $pdo->query('SELECT * FROM provinsi ORDER BY id')->fetchAll();

    $kab = [];
    foreach ($pdo->query('SELECT provinsi_id, nama FROM kabupaten ORDER BY id') as $row) {
        $kab[$row['provinsi_id']][] = $row['nama'];
    }

    return array_map(function ($p) use ($kab) {
        return [
            'id'            => (int)$p['id'],
            'nama'          => $p['nama'],
            'lat'           => (float)$p['lat'],
            'lng'           => (float)$p['lng'],
            'luas'          => $p['luas'],
            'penduduk'      => $p['penduduk'],
            'ipm'           => $p['ipm'],
            'pdrb'          => $p['pdrb'],
            'kabupaten'     => $kab[$p['id']] ?? [],
            'komoditasUtama'=> $p['komoditas_utama'],
            'wisata'        => $p['wisata_unggulan'],
            'foto'          => $p['foto'],
        ];
    }, $provinsi);
}

function getKomoditasList(PDO $pdo): array
{
    $rows = $pdo->query('SELECT nama, kategori, produksi, sentra, foto FROM komoditas ORDER BY id')->fetchAll();
    return array_map(fn($r) => [
        'nama' => $r['nama'], 'kategori' => $r['kategori'], 'produksi' => $r['produksi'],
        'top' => $r['sentra'], 'foto' => $r['foto'],
    ], $rows);
}

/** Label wilayah, mis. "Kota Bukittinggi" / "Kabupaten Samosir"; null jika kosong. */
function labelKabupaten(?string $nama, ?string $jenis): ?string
{
    return $nama === null ? null : ucfirst((string)$jenis) . ' ' . $nama;
}

function nullableFloat($v): ?float
{
    return $v === null ? null : (float)$v;
}

function getWisataList(PDO $pdo): array
{
    $rows = $pdo->query('SELECT w.id, w.nama, w.provinsi_id, p.nama AS provinsi, w.kabupaten_id,
                                k.nama AS kab_nama, k.jenis AS kab_jenis, w.kategori, w.rating,
                                w.deskripsi, w.foto, w.lat, w.lng
                         FROM wisata w
                         JOIN provinsi p ON p.id = w.provinsi_id
                         LEFT JOIN kabupaten k ON k.id = w.kabupaten_id
                         ORDER BY w.id')->fetchAll();
    return array_map(fn($r) => [
        'id' => (int)$r['id'], 'nama' => $r['nama'], 'provId' => (int)$r['provinsi_id'], 'provinsi' => $r['provinsi'],
        'kabupatenId' => $r['kabupaten_id'] !== null ? (int)$r['kabupaten_id'] : null,
        'kabupaten' => labelKabupaten($r['kab_nama'], $r['kab_jenis']),
        'kategori' => $r['kategori'], 'rating' => nullableFloat($r['rating']),
        'foto' => $r['foto'], 'desc' => $r['deskripsi'],
        'lat' => nullableFloat($r['lat']), 'lng' => nullableFloat($r['lng']),
    ], $rows);
}

function getKulinerList(PDO $pdo): array
{
    $rows = $pdo->query('SELECT u.id, u.nama, u.provinsi_id, p.nama AS provinsi, u.kabupaten_id,
                                k.nama AS kab_nama, k.jenis AS kab_jenis, u.asal, u.deskripsi, u.foto, u.lat, u.lng
                         FROM kuliner u
                         JOIN provinsi p ON p.id = u.provinsi_id
                         LEFT JOIN kabupaten k ON k.id = u.kabupaten_id
                         ORDER BY u.id')->fetchAll();
    return array_map(fn($r) => [
        'id' => (int)$r['id'], 'nama' => $r['nama'], 'provId' => (int)$r['provinsi_id'], 'provinsi' => $r['provinsi'],
        'kabupatenId' => $r['kabupaten_id'] !== null ? (int)$r['kabupaten_id'] : null,
        'kabupaten' => labelKabupaten($r['kab_nama'], $r['kab_jenis']),
        'asal' => $r['asal'], 'foto' => $r['foto'], 'desc' => $r['deskripsi'],
        'lat' => nullableFloat($r['lat']), 'lng' => nullableFloat($r['lng']),
    ], $rows);
}

/** Semua kabupaten/kota untuk dropdown filter (id, provId, nama, label). */
function getKabupatenList(PDO $pdo): array
{
    $rows = $pdo->query('SELECT id, provinsi_id, nama, jenis FROM kabupaten ORDER BY nama')->fetchAll();
    return array_map(fn($r) => [
        'id' => (int)$r['id'], 'provId' => (int)$r['provinsi_id'], 'nama' => $r['nama'],
        'label' => labelKabupaten($r['nama'], $r['jenis']),
    ], $rows);
}

/** Titik lokasi untuk peta (peta.php). */
function getLokasiPeta(PDO $pdo): array
{
    $rows = $pdo->query('SELECT l.wilayah, p.nama AS provinsi, l.lat, l.lng, l.nama, l.kategori, l.foto
                         FROM lokasi_peta l JOIN provinsi p ON p.id = l.provinsi_id ORDER BY l.id')->fetchAll();
    return array_map(fn($r) => [
        'wilayah' => $r['wilayah'], 'provinsi' => $r['provinsi'], 'lat' => (float)$r['lat'],
        'lng' => (float)$r['lng'], 'nama' => $r['nama'], 'kategori' => $r['kategori'], 'foto' => $r['foto'] ?? '',
    ], $rows);
}

function countKabupaten(PDO $pdo): int
{
    return (int)$pdo->query('SELECT COUNT(*) FROM kabupaten')->fetchColumn();
}

/** <option> untuk dropdown filter provinsi. */
function provinsiOptions(array $provinsiList, string $selected = ''): string
{
    $html = '';
    foreach ($provinsiList as $p) {
        $sel = ($selected !== '' && $p['nama'] === $selected) ? ' selected' : '';
        $html .= '<option value="' . e($p['nama']) . '"' . $sel . '>' . e($p['nama']) . "</option>\n";
    }
    return $html;
}