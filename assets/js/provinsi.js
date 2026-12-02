// Provinsi: halaman detail, grafik, dan modal daftar provinsi

let regionChartInst = null;

window.openProvinceDetail = function(id) {
    const prov = sumateraProvinces.find(p => p.id === id);
    if (!prov) return;

    document.getElementById('detail-provinsi-badge').innerText = "Provinsi " + prov.nama;
    document.getElementById('detail-nama-wilayah').innerText = prov.nama;
    document.getElementById('detail-luas').innerText = prov.luas;
    document.getElementById('detail-penduduk').innerText = prov.penduduk;
    document.getElementById('detail-pdrb').innerText = prov.pdrb ?? '-';
    document.getElementById('detail-ipm').innerText = prov.ipm;

    const kabList = document.getElementById('detail-kabupaten-list');
    kabList.innerHTML = prov.kabupaten.map(k => `<li class="list-group-item d-flex justify-content-between align-items-center">${esc(k)} <span class="badge bg-primary rounded-pill">Aktif</span></li>`).join('');

    switchTab('detail');
    initRegionChart(prov.nama);
};

function initRegionChart(provName) {
    const ctx = document.getElementById('regionProductionChart').getContext('2d');
    if (regionChartInst) regionChartInst.destroy();

    regionChartInst = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['2022', '2023', '2024', '2025'],
            datasets: [{
                label: `Produksi Komoditas ${provName} (Ribu Ton)`,
                data: [1200, 1450, 1600, 1850],
                backgroundColor: '#2F855A',
                borderRadius: 6
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
}

window.showProvincesModal = function() {
    const container = document.getElementById('provinces-modal-list');
    container.innerHTML = "";

    sumateraProvinces.forEach(prov => {
        container.innerHTML += `
            <div class="col-md-6">
                <div class="card card-custom h-100 border p-3">
                    <div class="d-flex align-items-center gap-3">
                        <img src="${esc(prov.foto)}" alt="${esc(prov.nama)}" style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px;">
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-1 text-primary">${esc(prov.nama)}</h6>
                            <p class="small text-muted mb-1" style="font-size: 0.78rem;">
                                <i class="bi bi-aspect-ratio me-1"></i>${esc(prov.luas)} | <i class="bi bi-people me-1"></i>${esc(prov.penduduk)}
                            </p>
                            <span class="badge bg-light text-dark border">${prov.kabupaten.length} Kab/Kota</span>
                        </div>
                    </div>
                    <div class="mt-2 pt-2 border-top d-flex gap-2">
                        <button class="btn btn-outline-primary btn-sm flex-fill" onclick="closeModalAndGoDetail(${prov.id})">
                            <i class="bi bi-info-circle me-1"></i> Detail
                        </button>
                        <button class="btn btn-accent btn-sm flex-fill text-dark fw-semibold" onclick="closeModalAndGoMap('${esc(prov.nama)}')">
                            <i class="bi bi-map me-1"></i> Peta
                        </button>
                    </div>
                </div>
            </div>
        `;
    });

    const modal = new bootstrap.Modal(document.getElementById('provincesModal'));
    modal.show();
};

window.closeModalAndGoDetail = function(provId) {
    const modalEl = document.getElementById('provincesModal');
    const modal = bootstrap.Modal.getInstance(modalEl);
    if (modal) modal.hide();
    openProvinceDetail(provId);
};