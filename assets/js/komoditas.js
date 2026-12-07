(window.__jsv = window.__jsv || {})['komoditas'] = 3;
// Modul komoditas unggulan

window.renderKomoditasList = function() {
    const cat = document.getElementById('filterKatKomoditas').value;
    const grid = document.getElementById('komoditas-grid');
    grid.innerHTML = "";

    const filtered = cat === "" ? komoditasData : komoditasData.filter(k => k.kategori === cat);
    filtered.forEach(item => {
        grid.innerHTML += `
            <div class="col-md-4">
                <div class="card card-custom h-100">
                    <div class="card-img-wrapper">
                        <span class="badge bg-primary badge-floating">${esc(item.kategori)}</span>
                        <img referrerpolicy="no-referrer" src="${esc(item.foto)}" alt="${esc(item.nama)}">
                    </div>
                    <div class="card-body p-3">
                        <h5 class="fw-bold mb-2">${esc(item.nama)}</h5>
                        <p class="text-muted small mb-1"><strong>Produksi:</strong> ${esc(item.produksi)}</p>
                        <p class="text-muted small mb-0"><strong>Sentra:</strong> ${esc(item.top)}</p>
                    </div>
                </div>
            </div>
        `;
    });
};

window.showKomoditasModal = function() {
    renderKomoditasModalList();
    const modal = new bootstrap.Modal(document.getElementById('komoditasModal'));
    modal.show();
};

window.renderKomoditasModalList = function() {
    const container = document.getElementById('komoditas-modal-list');
    const query = (document.getElementById('searchKomoditasModalInput')?.value || '').toLowerCase();
    const category = document.getElementById('filterKategoriKomoditasModal')?.value || '';

    container.innerHTML = "";

    const filtered = komoditasData.filter(item => {
        const matchesQuery = item.nama.toLowerCase().includes(query) || item.top.toLowerCase().includes(query);
        const matchesCat = !category || item.kategori === category;
        return matchesQuery && matchesCat;
    });

    if (filtered.length === 0) {
        container.innerHTML = `<div class="col-12 text-center text-muted py-4"><i class="bi bi-box-seam fs-3 d-block mb-2"></i>Komoditas tidak ditemukan.</div>`;
        return;
    }

    filtered.forEach(item => {
        container.innerHTML += `
            <div class="col-md-6">
                <div class="card card-custom h-100 p-2 border d-flex flex-row gap-3 align-items-center">
                    <img referrerpolicy="no-referrer" src="${esc(item.foto)}" alt="${esc(item.nama)}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                    <div class="flex-grow-1">
                        <span class="badge bg-warning text-dark mb-1">${esc(item.kategori)}</span>
                        <h6 class="fw-bold mb-1 text-dark">${esc(item.nama)}</h6>
                        <p class="small text-muted mb-0"><strong>Vol:</strong> ${esc(item.produksi)}</p>
                        <small class="text-secondary d-block" style="font-size:0.75rem;"><strong>Sentra:</strong> ${esc(item.top)}</small>
                    </div>
                </div>
            </div>
        `;
    });
};