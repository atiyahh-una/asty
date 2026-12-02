<!-- 3. DETAIL WILAYAH / PROVINSI -->
    <div id="section-detail" class="content-section" style="display: none;">
        <div class="mb-3">
            <button class="btn btn-outline-secondary btn-sm" onclick="switchTab('peta')"><i class="bi bi-arrow-left me-1"></i> Kembali ke Peta</button>
        </div>
        <div class="card card-custom p-4 mb-4 border-start border-primary border-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <span class="badge bg-success mb-2" id="detail-provinsi-badge">Provinsi</span>
                    <h2 class="fw-bold text-primary mb-0" id="detail-nama-wilayah">Nama Wilayah</h2>
                </div>
            </div>
            <hr>
            <div class="row text-center g-3">
                <div class="col-md-3">
                    <div class="p-2 border rounded bg-light">
                        <small class="text-muted d-block">Luas Wilayah</small>
                        <span class="fw-bold fs-5" id="detail-luas">-</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-2 border rounded bg-light">
                        <small class="text-muted d-block">Jumlah Penduduk</small>
                        <span class="fw-bold fs-5" id="detail-penduduk">-</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-2 border rounded bg-light">
                        <small class="text-muted d-block">PDRB</small>
                        <span class="fw-bold fs-5" id="detail-pdrb">-</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-2 border rounded bg-light">
                        <small class="text-muted d-block">IPM</small>
                        <span class="fw-bold fs-5" id="detail-ipm">-</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-7">
                <div class="card card-custom p-3 h-100">
                    <h5 class="fw-bold text-primary mb-3"><i class="bi bi-bar-chart-fill me-2"></i>Grafik Produksi Komoditas Utama</h5>
                    <canvas id="regionProductionChart"></canvas>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card card-custom p-3 h-100">
                    <h5 class="fw-bold text-primary mb-3"><i class="bi bi-buildings me-2"></i>Daftar Kabupaten / Kota</h5>
                    <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
                        <ul class="list-group list-group-flush small" id="detail-kabupaten-list">
                            <!-- Populated dynamically -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>