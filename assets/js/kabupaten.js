(window.__jsv = window.__jsv || {})['kabupaten'] = 3;
// Modal daftar kabupaten/kota

window.showKabupatenModal = function() {
    renderKabupatenModalList();
    const modal = new bootstrap.Modal(document.getElementById('kabupatenModal'));
    modal.show();
};

window.renderKabupatenModalList = function() {
    const container = document.getElementById('kabupaten-modal-list');
    const query = (document.getElementById('searchKabupatenInput')?.value || '').toLowerCase();
    const selectedProv = document.getElementById('filterProvinsiKabModal')?.value || '';

    container.innerHTML = "";

    let allKabupaten = [];
    sumateraProvinces.forEach(prov => {
        if (selectedProv && prov.nama !== selectedProv) return;
        prov.kabupaten.forEach(kab => {
            if (!query || kab.toLowerCase().includes(query) || prov.nama.toLowerCase().includes(query)) {
                allKabupaten.push({ kab, provNama: prov.nama, provId: prov.id });
            }
        });
    });

    if (allKabupaten.length === 0) {
        container.innerHTML = `<div class="col-12 text-center text-muted py-4"><i class="bi bi-search fs-3 d-block mb-2"></i>Kabupaten/Kota tidak ditemukan.</div>`;
        return;
    }

    allKabupaten.forEach(item => {
        container.innerHTML += `
            <div class="col-md-4 col-sm-6">
                <div class="card card-custom p-2 border d-flex flex-row justify-content-between align-items-center">
                    <div>
                        <strong class="d-block text-dark small">${esc(item.kab)}</strong>
                        <small class="text-muted" style="font-size:0.75rem;">${esc(item.provNama)}</small>
                    </div>
                    <a class="btn btn-sm btn-outline-success p-1 px-2" href="detail.php?id=${Number(item.provId)}" title="Lihat Detail Wilayah">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>
        `;
    });
};

window.closeKabModalAndGoDetail = function(provId) {
    const modalEl = document.getElementById('kabupatenModal');
    const modal = bootstrap.Modal.getInstance(modalEl);
    if (modal) modal.hide();
    openProvinceDetail(provId);
};