<!-- 2. PETA INTERAKTIF SUMATERA -->
    <div id="section-peta">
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
                        <select id="filterProvinsiMap" class="form-select form-select-sm" onchange="onProvinsiMapChange()">
                            <option value="">-- Semua 10 Provinsi --</option>
<?= provinsiOptions($provinsiList, $pilihProvinsi ?? '') ?>
</select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold" for="filterKabupatenMap">Kabupaten / Kota</label>
                        <select id="filterKabupatenMap" class="form-select form-select-sm" onchange="onKabupatenMapChange()" disabled>
                            <option value="">-- Pilih provinsi dulu --</option>
                        </select>
                    </div>
                    <div id="daftar-kabupaten-peta" class="mb-2"></div>
                    <div id="peta-pesan" class="small text-warning-emphasis mb-2"></div>
                    <hr>
                    <div class="small text-muted mb-2" id="peta-info"></div>
                    <div class="alert alert-info py-2 px-3 small mb-0">
                        <i class="bi bi-info-circle me-1"></i> Klik marker provinsi atau kabupaten di peta untuk melihat daftar lengkap kabupaten beserta rincian komoditas dan wisata.
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="card card-custom p-2 position-relative">
                    <div id="map"></div>
                </div>
            </div>
        </div>
    </div>