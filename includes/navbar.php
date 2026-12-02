<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
  <div class="container-fluid px-4">
    <a class="navbar-brand d-flex align-items-center fw-bold gap-2" href="javascript:void(0)" onclick="switchTab('beranda')">
      <i class="bi bi-map-fill text-warning fs-3"></i>
      <span>PetaKomoditas <small class="fs-6 text-warning fw-normal">Sumatera</small></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto gap-1">
        <li class="nav-item"><a class="nav-link active" href="javascript:void(0)" onclick="switchTab('beranda')" id="tab-beranda-btn"><i class="bi bi-house-door me-1"></i> Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="javascript:void(0)" onclick="switchTab('peta')" id="tab-peta-btn"><i class="bi bi-geo-alt me-1"></i> Peta Sumatera</a></li>
        <li class="nav-item"><a class="nav-link" href="javascript:void(0)" onclick="switchTab('komoditas')" id="tab-komoditas-btn"><i class="bi bi-boxes me-1"></i> Komoditas</a></li>
        <li class="nav-item"><a class="nav-link" href="javascript:void(0)" onclick="switchTab('pariwisata')" id="tab-pariwisata-btn"><i class="bi bi-camera me-1"></i> Wisata & Kuliner</a></li>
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