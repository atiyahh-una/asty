<!-- 4. KOMODITAS MODULE -->
    <div id="section-komoditas" class="content-section" style="display: none;">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h3 class="fw-bold text-primary mb-0"><i class="bi bi-boxes me-2"></i>Modul Komoditas Unggulan Sumatera</h3>
                <p class="text-muted small mb-0">Pertanian, Perkebunan, Peternakan, dan Perikanan.</p>
            </div>
            <div>
                <select class="form-select form-select-sm" id="filterKatKomoditas" onchange="renderKomoditasList()">
                    <option value="">Semua Kategori</option>
                    <option value="Pertanian">Pertanian</option>
                    <option value="Perkebunan">Perkebunan</option>
                    <option value="Peternakan">Peternakan</option>
                    <option value="Perikanan">Perikanan</option>
                </select>
            </div>
        </div>
        <div class="row g-4" id="komoditas-grid"></div>
    </div>