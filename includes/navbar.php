<?php /* Variabel: $activePage = beranda | peta | komoditas | pariwisata */
$activePage = $activePage ?? '';
$menu = [
    'beranda'    => ['index.php',          'bi-house-door', 'Beranda'],
    'peta'       => ['peta.php',           'bi-geo-alt',    'Peta Sumatera'],
    'komoditas'  => ['komoditas.php',      'bi-boxes',      'Komoditas'],
    'pariwisata' => ['wisata-kuliner.php', 'bi-camera',     'Wisata & Kuliner'],
];
?>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
  <div class="container-fluid px-4">
    <a class="navbar-brand d-flex align-items-center fw-bold gap-2" href="index.php">
      <i class="bi bi-map-fill text-warning fs-3"></i>
      <span>PetaKomoditas <small class="fs-6 text-warning fw-normal">Sumatera</small></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto gap-1">
        <?php foreach ($menu as $key => [$url, $icon, $label]): ?>
        <li class="nav-item"><a class="nav-link<?= $activePage === $key ? ' active' : '' ?>" href="<?= e($url) ?>"><i class="bi <?= e($icon) ?> me-1"></i> <?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <div class="d-flex ms-3 gap-2 align-items-center">
        <button class="btn btn-warning btn-sm fw-bold px-3 d-flex align-items-center gap-1 shadow-sm" onclick="showGlobalSearchModal()">
          <i class="bi bi-search"></i> <span>Cari Data</span>
        </button>
        <button class="btn btn-outline-light btn-sm rounded-circle p-2" id="btnDarkMode" onclick="toggleDarkMode()" title="Ganti Tema"><i class="bi bi-moon-stars"></i></button>
      </div>
    </div>
  </div>
</nav>