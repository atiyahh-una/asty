<!-- Modal Daftar 10 Provinsi Sumatera -->
<div class="modal fade" id="provincesModal" tabindex="-1" aria-labelledby="provincesModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content card-custom border-0 shadow">
      <div class="modal-header bg-primary-custom text-white py-3">
        <h5 class="modal-title fw-bold" id="provincesModalLabel">
          <i class="bi bi-geo-alt-fill text-warning me-2"></i>Daftar 10 Provinsi di Pulau Sumatera
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <p class="text-muted small mb-3">Klik pada nama provinsi untuk membuka statistik detail wilayah atau jelajahi lokasi pada peta GIS.</p>
        <div class="row g-3" id="provinces-modal-list">
          <!-- Populated dynamically via JS -->
        </div>
      </div>
      <div class="modal-footer bg-light py-2">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Daftar Kabupaten / Kota Sumatera -->
<div class="modal fade" id="kabupatenModal" tabindex="-1" aria-labelledby="kabupatenModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content card-custom border-0 shadow">
      <div class="modal-header bg-success text-white py-3">
        <h5 class="modal-title fw-bold" id="kabupatenModalLabel">
          <i class="bi bi-buildings-fill me-2"></i>Daftar Kabupaten & Kota se-Sumatera
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-2 mb-3">
          <div class="col-md-6">
            <input type="text" id="searchKabupatenInput" class="form-control form-control-sm" placeholder="Cari nama kabupaten/kota..." onkeyup="renderKabupatenModalList()">
          </div>
          <div class="col-md-6">
            <select id="filterProvinsiKabModal" class="form-select form-select-sm" onchange="renderKabupatenModalList()">
              <option value="">-- Semua Provinsi --</option>
<?= provinsiOptions($provinsiList) ?>
</select>
          </div>
        </div>
        <div class="row g-2" id="kabupaten-modal-list">
          <!-- Populated dynamically via JS -->
        </div>
      </div>
      <div class="modal-footer bg-light py-2">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Daftar Komoditas Unggulan Sumatera -->
<div class="modal fade" id="komoditasModal" tabindex="-1" aria-labelledby="komoditasModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content card-custom border-0 shadow">
      <div class="modal-header bg-warning text-dark py-3">
        <h5 class="modal-title fw-bold" id="komoditasModalLabel">
          <i class="bi bi-box-seam-fill me-2"></i>Komoditas Unggulan Pulau Sumatera
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-2 mb-3">
          <div class="col-md-6">
            <input type="text" id="searchKomoditasModalInput" class="form-control form-control-sm" placeholder="Cari komoditas..." onkeyup="renderKomoditasModalList()">
          </div>
          <div class="col-md-6">
            <select id="filterKategoriKomoditasModal" class="form-select form-select-sm" onchange="renderKomoditasModalList()">
              <option value="">-- Semua Kategori --</option>
              <option value="Perkebunan">Perkebunan</option>
              <option value="Pertanian">Pertanian</option>
              <option value="Peternakan">Peternakan</option>
              <option value="Perikanan">Perikanan</option>
            </select>
          </div>
        </div>
        <div class="row g-3" id="komoditas-modal-list">
          <!-- Populated dynamically via JS -->
        </div>
      </div>
      <div class="modal-footer bg-light py-2">
        <button type="button" class="btn btn-primary btn-sm" onclick="closeModalAndGoTab('komoditasModal', 'komoditas')"><i class="bi bi-boxes me-1"></i> Buka Modul Komoditas</button>
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Daftar Wisata & Kuliner Khas -->
<div class="modal fade" id="wisataKulinerModal" tabindex="-1" aria-labelledby="wisataKulinerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content card-custom border-0 shadow">
      <div class="modal-header bg-info text-white py-3">
        <h5 class="modal-title fw-bold" id="wisataKulinerModalLabel">
          <i class="bi bi-camera-fill me-2"></i>Destinasi Wisata & Kuliner Khas Sumatera
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-2 mb-3">
          <div class="col-md-5">
            <input type="text" id="searchWisataKulinerModalInput" class="form-control form-control-sm" placeholder="Cari tempat wisata atau kuliner..." onkeyup="renderWisataKulinerModalList()">
          </div>
          <div class="col-md-4">
            <select id="filterTipeWisataKulinerModal" class="form-select form-select-sm" onchange="renderWisataKulinerModalList()">
              <option value="semua">Semua (Wisata & Kuliner)</option>
              <option value="wisata">Wisata Saja</option>
              <option value="kuliner">Kuliner Khas Saja</option>
            </select>
          </div>
          <div class="col-md-3">
            <select id="filterProvinsiWisataKulinerModal" class="form-select form-select-sm" onchange="renderWisataKulinerModalList()">
              <option value="">-- Semua Provinsi --</option>
<?= provinsiOptions($provinsiList) ?>
</select>
          </div>
        </div>
        <div class="row g-3" id="wisatakuliner-modal-list">
          <!-- Populated dynamically via JS -->
        </div>
      </div>
      <div class="modal-footer bg-light py-2">
        <button type="button" class="btn btn-primary btn-sm" onclick="closeModalAndGoTab('wisataKulinerModal', 'pariwisata')"><i class="bi bi-compass me-1"></i> Buka Modul Wisata & Kuliner</button>
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Pencarian Langsung Global -->
<div class="modal fade" id="globalSearchModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content card-custom border-0 shadow">
      <div class="modal-header bg-primary-custom text-white py-3">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-search text-warning me-2"></i>Pencarian Langsung Potensi Sumatera
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="input-group mb-3 shadow-sm">
          <span class="input-group-text bg-white"><i class="bi bi-search text-primary"></i></span>
          <input type="text" id="globalSearchInput" class="form-control form-control-lg" placeholder="Ketik nama provinsi, kabupaten, wisata, kuliner, atau komoditas..." onkeyup="executeGlobalSearch()" autofocus>
        </div>
        <div id="globalSearchResults" class="row g-2" style="max-height: 400px; overflow-y: auto;">
          <!-- Dynamic search results -->
        </div>
      </div>
      <div class="modal-footer bg-light py-2">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>