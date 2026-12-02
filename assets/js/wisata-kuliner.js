// Modul wisata & kuliner

window.renderWisataList = function() {
    const search = (document.getElementById('searchWisata')?.value || '').toLowerCase();
    const grid = document.getElementById('wisata-grid');
    grid.innerHTML = "";

    const filtered = wisataData.filter(w => w.nama.toLowerCase().includes(search) || w.provinsi.toLowerCase().includes(search));
    filtered.forEach(w => {
        grid.innerHTML += `
            <div class="col-lg-4 col-md-6">
                <div class="card card-custom h-100">
                    <div class="card-img-wrapper">
                        <span class="badge bg-success badge-floating">${esc(w.kategori)}</span>
                        <img src="${esc(w.foto)}" alt="${esc(w.nama)}">
                    </div>
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small class="text-muted"><i class="bi bi-geo-alt text-danger me-1"></i>${esc(w.provinsi)}</small>
                            <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>${w.rating}</span>
                        </div>
                        <h5 class="fw-bold mb-2">${esc(w.nama)}</h5>
                        <p class="text-secondary small mb-0">${esc(w.desc)}</p>
                    </div>
                </div>
            </div>
        `;
    });
};

window.renderKulinerList = function() {
    const search = (document.getElementById('searchKuliner')?.value || '').toLowerCase();
    const grid = document.getElementById('kuliner-grid');
    grid.innerHTML = "";

    const filtered = kulinerData.filter(k => k.nama.toLowerCase().includes(search) || k.provinsi.toLowerCase().includes(search));
    filtered.forEach(k => {
        grid.innerHTML += `
            <div class="col-lg-4 col-md-6">
                <div class="card card-custom h-100">
                    <div class="card-img-wrapper">
                        <span class="badge bg-warning text-dark badge-floating">${esc(k.provinsi)}</span>
                        <img src="${esc(k.foto)}" alt="${esc(k.nama)}">
                    </div>
                    <div class="card-body p-3">
                        <small class="text-muted"><i class="bi bi-shop text-warning me-1"></i>Asal: ${esc(k.asal)}</small>
                        <h5 class="fw-bold mb-2">${esc(k.nama)}</h5>
                        <p class="text-secondary small mb-0">${esc(k.desc)}</p>
                    </div>
                </div>
            </div>
        `;
    });
};

window.showWisataKulinerModal = function() {
    renderWisataKulinerModalList();
    const modal = new bootstrap.Modal(document.getElementById('wisataKulinerModal'));
    modal.show();
};

window.renderWisataKulinerModalList = function() {
    const container = document.getElementById('wisatakuliner-modal-list');
    const query = (document.getElementById('searchWisataKulinerModalInput')?.value || '').toLowerCase();
    const tipe = document.getElementById('filterTipeWisataKulinerModal')?.value || 'semua';
    const prov = document.getElementById('filterProvinsiWisataKulinerModal')?.value || '';

    container.innerHTML = "";

    let items = [];

    if (tipe === 'semua' || tipe === 'wisata') {
        wisataData.forEach(w => {
            if ((!prov || w.provinsi === prov) && (w.nama.toLowerCase().includes(query) || w.provinsi.toLowerCase().includes(query))) {
                items.push({ ...w, tipe: 'Wisata', badgeBg: 'bg-success' });
            }
        });
    }

    if (tipe === 'semua' || tipe === 'kuliner') {
        kulinerData.forEach(k => {
            if ((!prov || k.provinsi === prov) && (k.nama.toLowerCase().includes(query) || k.provinsi.toLowerCase().includes(query) || k.asal.toLowerCase().includes(query))) {
                items.push({ ...k, tipe: 'Kuliner', rating: 'Khas', badgeBg: 'bg-warning text-dark' });
            }
        });
    }

    if (items.length === 0) {
        container.innerHTML = `<div class="col-12 text-center text-muted py-4"><i class="bi bi-camera fs-3 d-block mb-2"></i>Data destinasi/kuliner tidak ditemukan.</div>`;
        return;
    }

    items.forEach(item => {
        container.innerHTML += `
            <div class="col-md-4 col-sm-6">
                <div class="card card-custom h-100 border">
                    <div style="height:120px; overflow:hidden; border-top-left-radius:12px; border-top-right-radius:12px;">
                        <img src="${esc(item.foto)}" alt="${esc(item.nama)}" style="width:100%; height:100%; object-fit:cover;">
                    </div>
                    <div class="p-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge ${item.badgeBg}">${item.tipe}</span>
                            <small class="text-muted" style="font-size:0.75rem;"><i class="bi bi-geo-alt text-danger me-1"></i>${esc(item.provinsi)}</small>
                        </div>
                        <strong class="d-block text-dark small text-truncate">${esc(item.nama)}</strong>
                        <p class="text-muted mb-0" style="font-size:0.75rem; line-height:1.2; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">${esc(item.desc)}</p>
                    </div>
                </div>
            </div>
        `;
    });
};