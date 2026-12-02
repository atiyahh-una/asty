<?php
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';

$lokasiSumatra = getLokasiPeta(getConnection());
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Sumatra Interaktif</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="assets/css/peta.css">
</head>
<body>
    <div id="map"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>const dataLokasi = <?= jsonForScript($lokasiSumatra) ?>;</script>
    <script src="assets/js/peta-map.js"></script>
</body>
</html>