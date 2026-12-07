<?php
/** Validasi input dan operasi simpan/hapus berdasarkan crud_config.php. */

function fieldLabels(array $entity): array
{
    $labels = ['id' => 'ID'];
    foreach ($entity['fields'] as $f) {
        $labels[$f['name']] = $f['label'];
    }
    return $labels;
}

/** @return array{0: array, 1: array} [nilai bersih, daftar error] */
function validateInput(PDO $pdo, array $entity, array $post): array
{
    $values = [];
    $errors = [];

    foreach ($entity['fields'] as $f) {
        $name  = $f['name'];
        $label = $f['label'];
        $raw   = trim((string)($post[$name] ?? ''));

        if ($raw === '') {
            if (!empty($f['required'])) {
                $errors[$name] = "$label wajib diisi.";
            }
            $values[$name] = null;
            continue;
        }

        switch ($f['type']) {
            case 'text':
            case 'textarea':
                $max = $f['max'] ?? 255;
                if (mb_strlen($raw) > $max) {
                    $errors[$name] = "$label maksimal $max karakter.";
                }
                break;

            case 'select':
                if (!in_array($raw, $f['options'], true)) {
                    $errors[$name] = "$label tidak valid.";
                }
                break;

            case 'provinsi':
                $stmt = $pdo->prepare('SELECT COUNT(*) FROM provinsi WHERE id = :id');
                $stmt->execute([':id' => $raw]);
                if (!ctype_digit($raw) || (int)$stmt->fetchColumn() === 0) {
                    $errors[$name] = "$label tidak valid.";
                } else {
                    $raw = (int)$raw;
                }
                break;

            case 'kabupaten':
                $stmt = $pdo->prepare('SELECT provinsi_id FROM kabupaten WHERE id = :id');
                $stmt->execute([':id' => $raw]);
                $kabProv = ctype_digit($raw) ? $stmt->fetchColumn() : false;
                if ($kabProv === false) {
                    $errors[$name] = "$label tidak valid.";
                } else {
                    $raw = (int)$raw;
                    $kabProvinsi = (int)$kabProv;
                }
                break;

            case 'number':
                if (!is_numeric($raw)) {
                    $errors[$name] = "$label harus berupa angka.";
                } elseif ((isset($f['min']) && $raw < $f['min']) || (isset($f['max']) && $raw > $f['max'])) {
                    $errors[$name] = "$label harus antara {$f['min']} dan {$f['max']}.";
                }
                break;

            case 'url':
                if (!filter_var($raw, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $raw)) {
                    $errors[$name] = "$label harus berupa alamat http:// atau https://.";
                } elseif (mb_strlen($raw) > 2000) {
                    $errors[$name] = "$label terlalu panjang.";
                }
                break;
        }

        $values[$name] = $raw;
    }

    // kabupaten harus berada di provinsi yang dipilih
    if (isset($kabProvinsi, $values['provinsi_id']) && $values['provinsi_id'] !== null
        && (int)$values['provinsi_id'] !== $kabProvinsi && !isset($errors['kabupaten_id'])) {
        $errors['kabupaten_id'] = 'Kabupaten/Kota tidak berada di provinsi yang dipilih.';
    }

    return [$values, $errors];
}

function saveRow(PDO $pdo, array $entity, array $values, ?int $id): int
{
    $cols = array_keys($values);   // nama kolom berasal dari config, bukan dari input pengguna

    if ($id === null) {
        $sql = sprintf('INSERT INTO %s (%s) VALUES (%s)', $entity['table'],
            implode(', ', $cols), implode(', ', array_map(fn($c) => ':' . $c, $cols)));
        $pdo->prepare($sql)->execute($values);
        return (int)$pdo->lastInsertId();
    }

    $sets = implode(', ', array_map(fn($c) => "$c = :$c", $cols));
    $pdo->prepare("UPDATE {$entity['table']} SET $sets WHERE id = :__id")->execute($values + ['__id' => $id]);
    return $id;
}

/** Kabupaten/kota dikelompokkan per provinsi untuk dropdown (optgroup). */
function kabupatenChoices(PDO $pdo): array
{
    $rows = $pdo->query('SELECT k.id, k.nama, k.jenis, p.nama AS provinsi
                         FROM kabupaten k JOIN provinsi p ON p.id = k.provinsi_id
                         ORDER BY p.nama, k.nama')->fetchAll();
    $grouped = [];
    foreach ($rows as $r) {
        $grouped[$r['provinsi']][] = ['id' => (int)$r['id'], 'label' => ucfirst($r['jenis']) . ' ' . $r['nama']];
    }
    return $grouped;
}

function provinsiChoices(PDO $pdo): array
{
    return $pdo->query('SELECT id, nama FROM provinsi ORDER BY nama')->fetchAll();
}