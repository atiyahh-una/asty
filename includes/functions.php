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

function getWisataList(PDO $pdo): array
{
    $rows = $pdo->query('SELECT w.id, w.nama, p.nama AS provinsi, w.kategori, w.rating, w.deskripsi, w.foto
                         FROM wisata w JOIN provinsi p ON p.id = w.provinsi_id ORDER BY w.id')->fetchAll();
    return array_map(fn($r) => [
        'id' => (int)$r['id'], 'nama' => $r['nama'], 'provinsi' => $r['provinsi'], 'kategori' => $r['kategori'],
        'rating' => (float)$r['rating'], 'foto' => $r['foto'], 'desc' => $r['deskripsi'],
    ], $rows);
}

function getKulinerList(PDO $pdo): array
{
    $rows = $pdo->query('SELECT k.id, k.nama, p.nama AS provinsi, k.asal, k.deskripsi, k.foto
                         FROM kuliner k JOIN provinsi p ON p.id = k.provinsi_id ORDER BY k.id')->fetchAll();
    return array_map(fn($r) => [
        'id' => (int)$r['id'], 'nama' => $r['nama'], 'provinsi' => $r['provinsi'], 'asal' => $r['asal'],
        'foto' => $r['foto'], 'desc' => $r['deskripsi'],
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
function provinsiOptions(array $provinsiList): string
{
    $html = '';
    foreach ($provinsiList as $p) {
        $html .= '<option value="' . e($p['nama']) . '">' . e($p['nama']) . "</option>\n";
    }
    return $html;
}