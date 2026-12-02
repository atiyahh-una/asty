<!-- 5. PARIWISATA & KULINER MODULE -->
    <div id="section-pariwisata" class="content-section" style="display: none;">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div>
                <h3 class="fw-bold text-primary mb-1"><i class="bi bi-camera me-2"></i>Destinasi Wisata & Kuliner Khas Sumatera</h3>
                <p class="text-muted small mb-0">Jelajahi keindahan alam dan warisan kuliner autentik dengan gambar lengkap.</p>
            </div>
        </div>
        
        <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold" id="pills-wisata-tab" data-bs-toggle="pill" data-bs-target="#pills-wisata" type="button">Destinasi Wisata</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold" id="pills-kuliner-tab" data-bs-toggle="pill" data-bs-target="#pills-kuliner" type="button">Kuliner Khas</button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-wisata">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <input type="text" id="searchWisata" class="form-control form-control-sm" placeholder="Cari destinasi wisata..." onkeyup="renderWisataList()">
                    </div>
                </div>
                <div class="row g-4" id="wisata-grid"></div>
            </div>
            <div class="tab-pane fade" id="pills-kuliner">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <input type="text" id="searchKuliner" class="form-control form-control-sm" placeholder="Cari kuliner khas..." onkeyup="renderKulinerList()">
                    </div>
                </div>
                <div class="row g-4" id="kuliner-grid"></div>
            </div>
        </div>
    </div>