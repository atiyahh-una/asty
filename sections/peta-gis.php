<!-- 2. PETA INTERAKTIF SUMATERA -->
    <div id="section-peta" class="content-section" style="display: none;">
        <div class="row g-3">
            <div class="col-lg-3">
                <div class="card card-custom p-3">
                    <h5 class="fw-bold mb-3 text-primary"><i class="bi bi-sliders me-2"></i>Peta Sumatera GIS</h5>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Cari Provinsi / Kabupaten</label>
                        <input type="text" id="searchMap" class="form-control form-control-sm" placeholder="Ketik wilayah..." oninput="filterMapMarkers()">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Filter Provinsi</label>
                        <select id="filterProvinsiMap" class="form-select form-select-sm" onchange="filterMapMarkers()">
                            <option value="">-- Semua 10 Provinsi --</option>
<?= provinsiOptions($provinsiList) ?>
</select>
                    </div>
                    <hr>
                    <div class="alert alert-info py-2 px-3 small mb-0">
                        <i class="bi bi-info-circle me-1"></i> Klik marker provinsi atau kabupaten di peta untuk melihat daftar lengkap kabupaten beserta rincian komoditas dan wisata.
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="card card-custom p-2 position-relative">
                    <!-- IFRAME DILETAKKAN DI SINI UNTUK MENGGANTIKAN map-container -->
                    <iframe id="petaIframe" src="peta.php" width="100%" height="600px" style="border: none; border-radius: 8px;"></iframe>
                </div>
            </div>
        </div>
    </div>