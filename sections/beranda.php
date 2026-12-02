<!-- 1. BERANDA -->
    <div id="section-beranda" class="content-section">
        <div class="hero-section text-center shadow-sm">
            <div class="container">
                <span class="badge bg-warning text-dark px-3 py-2 mb-3 fw-bold rounded-pill">Portal Geografis & Destinasi Pulau Sumatera</span>
                <h1 class="display-4 fw-bold mb-3">PetaKomoditas Sumatera</h1>
                <p class="lead mb-4 mx-auto" style="max-width: 750px;">Menjelajahi potensi 10 provinsi di Pulau Sumatera mulai dari komoditas unggulan, destinasi wisata, hingga kuliner khas berbasis peta interaktif.</p>
                <div class="d-flex justify-content-center gap-2 mb-4 mx-auto" style="max-width: 600px;">
                    <div class="input-group shadow">
                        <span class="bg-white border-0 input-group-text text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control border-0 py-2 fs-6" placeholder="Cari provinsi, kabupaten, komoditas, atau wisata..." onclick="showGlobalSearchModal()" readonly style="cursor: pointer;">
                        <button class="btn btn-warning fw-bold px-4 text-dark" onclick="showGlobalSearchModal()">Cari</button>
                    </div>
                </div>
                <div class="d-flex justify-content-center gap-3">
                    <button class="btn btn-accent btn-lg px-4 shadow" onclick="switchTab('peta')"><i class="bi bi-map me-2"></i> Buka Peta Sumatera</button>
                    <button class="btn btn-outline-light btn-lg px-4" onclick="switchTab('pariwisata')"><i class="bi bi-compass me-2"></i> Eksplorasi Destinasi</button>
                </div>
            </div>
        </div>

        <!-- Animated Counters -->
        <div class="row g-4 mb-5 text-center">
            <div class="col-md-3">
                <div class="card card-custom p-4 border-start border-primary border-4 position-relative" style="cursor: pointer;" onclick="showProvincesModal()" title="Klik untuk lihat daftar provinsi">
                    <span class="position-absolute top-0 end-0 m-2 badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill small">Klik Detail <i class="bi bi-chevron-right ms-1"></i></span>
                    <h2 class="fw-bold text-primary display-6"><?= (int)$totalProvinsi ?></h2>
                    <p class="text-muted mb-0 fw-semibold"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Provinsi di Sumatera</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-custom p-4 border-start border-success border-4 position-relative" style="cursor: pointer;" onclick="showKabupatenModal()" title="Klik untuk lihat daftar kabupaten/kota">
                    <span class="position-absolute top-0 end-0 m-2 badge bg-success-subtle text-success border border-success-subtle rounded-pill small">Klik Detail <i class="bi bi-chevron-right ms-1"></i></span>
                    <h2 class="fw-bold text-success display-6"><?= (int)$totalKabupaten ?></h2>
                    <p class="text-muted mb-0 fw-semibold"><i class="bi bi-buildings-fill text-success me-1"></i> Kabupaten / Kota</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-custom p-4 border-start border-warning border-4 position-relative" style="cursor: pointer;" onclick="showKomoditasModal()" title="Klik untuk lihat daftar komoditas unggulan">
                    <span class="position-absolute top-0 end-0 m-2 badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill small">Klik Detail <i class="bi bi-chevron-right ms-1"></i></span>
                    <h2 class="fw-bold text-warning display-6">185+</h2>
                    <p class="text-muted mb-0 fw-semibold"><i class="bi bi-box-seam-fill text-warning me-1"></i> Komoditas Unggulan</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-custom p-4 border-start border-info border-4 position-relative" style="cursor: pointer;" onclick="showWisataKulinerModal()" title="Klik untuk lihat destinasi & kuliner">
                    <span class="position-absolute top-0 end-0 m-2 badge bg-info-subtle text-info border border-info-subtle rounded-pill small">Klik Detail <i class="bi bi-chevron-right ms-1"></i></span>
                    <h2 class="fw-bold text-info display-6">520+</h2>
                    <p class="text-muted mb-0 fw-semibold"><i class="bi bi-camera-fill text-info me-1"></i> Destinasi & Kuliner</p>
                </div>
            </div>
        </div>
    </div>