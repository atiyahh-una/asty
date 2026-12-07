(window.__jsv = window.__jsv || {})['wisata-kuliner'] = 3;
// Modul wisata & kuliner (filter provinsi/kabupaten + tombol Google Maps)

// Tautan Google Maps: pakai koordinat jika ada, jika tidak cari berdasarkan nama + wilayah
window.mapsUrl = function(item) {
    const query = (item.lat != null && item.lng != null)
        ? `${item.lat},${item.lng}`
        : [item.nama, item.kabupaten, item.provinsi].filter(Boolean).join(', ');
    return 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(query);
};

function mapsButton(item) {
    return `<a href="${esc(mapsUrl(item))}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-danger mt-3">
                <i class="bi bi-geo-alt-fill me-1"></i>Buka di Google Maps</a>`;
}

function lokasiLabel(item) {
    return [item.kabupaten, item.provinsi].filter(Boolean).map(esc).join(', ');
}

// ---------- Filter provinsi & kabupaten (keduanya opsional) ----------

function getFilterWilayah() {
    return {
        prov: Number(document.getElementById('filterProvinsiWK')?.value) || 0,
        kab: Number(document.getElementById('filterKabupatenWK')?.value) || 0
    };
}

function cocokWilayah(item, f) {
    return (!f.prov || item.provId === f.prov) && (!f.kab || item.kabupatenId === f.kab);
}

window.initFilterWisataKuliner = function() {
    const selProv = document.getElementById('filterProvinsiWK');
    if (!selProv) return;
    sumateraProvinces.forEach(p => selProv.add(new Option(p.nama, p.id)));
};

window.onProvinsiWKChange = function() {
    const prov = Number(document.getElementById('filterProvinsiWK').value) || 0;
    const selKab = document.getElementById('filterKabupatenWK');

    selKab.length = 1;                       // sisakan "Semua Kabupaten / Kota"
    selKab.value = '';
    kabupatenList.filter(k => k.provId === prov).forEach(k => selKab.add(new Option(k.label, k.id)));
    selKab.disabled = !prov;

    renderWisataKulinerFilter();
};

window.renderWisataKulinerFilter = function() {
    renderWisataList();
    renderKulinerList();
};

window.resetFilterWK = function() {
    document.getElementById('filterProvinsiWK').value = '';
    document.getElementById('searchWisata').value = '';
    document.getElementById('searchKuliner').value = '';
    onProvinsiWKChange();
};

function emptyState(text) {
    return `<div class="col-12 text-center text-muted py-5"><i class="bi bi-search fs-3 d-block mb-2"></i>${esc(text)}</div>`;
}

// ---------- Daftar wisata ----------

window.renderWisataList = function() {
    const search = (document.getElementById('searchWisata')?.value || '').toLowerCase();
    const f = getFilterWilayah();
    const grid = document.getElementById('wisata-grid');
    grid.innerHTML = "";

    const filtered = wisataData.filter(w => cocokWilayah(w, f) &&
        `${w.nama} ${w.provinsi} ${w.kabupaten || ''}`.toLowerCase().includes(search));

    document.getElementById('wisata-info').textContent = `Menampilkan ${filtered.length} dari ${wisataData.length} destinasi wisata`;
    if (filtered.length === 0) {
        grid.innerHTML = emptyState('Belum ada destinasi wisata untuk filter ini.');
        return;
    }

    filtered.forEach(w => {
        grid.innerHTML += `
            <div class="col-lg-4 col-md-6">
                <div class="card card-custom h-100">
                    <div class="card-img-wrapper">
                        <span class="badge bg-success badge-floating">${esc(w.kategori)}</span>
                        <img referrerpolicy="no-referrer" src="${esc(w.foto)}" alt="${esc(w.nama)}">
                    </div>
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small class="text-muted"><i class="bi bi-geo-alt text-danger me-1"></i>${lokasiLabel(w)}</small>
                            <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>${w.rating ?? '-'}</span>
                        </div>
                        <h5 class="fw-bold mb-2">${esc(w.nama)}</h5>
                        <p class="text-secondary small mb-0">${esc(w.desc)}</p>
                        ${mapsButton(w)}
                    </div>
                </div>
            </div>
        `;
    });
};

// ---------- Daftar kuliner ----------

window.renderKulinerList = function() {
    const search = (document.getElementById('searchKuliner')?.value || '').toLowerCase();
    const f = getFilterWilayah();
    const grid = document.getElementById('kuliner-grid');
    grid.innerHTML = "";

    const filtered = kulinerData.filter(k => cocokWilayah(k, f) &&
        `${k.nama} ${k.provinsi} ${k.kabupaten || ''} ${k.asal || ''}`.toLowerCase().includes(search));

    document.getElementById('kuliner-info').textContent = `Menampilkan ${filtered.length} dari ${kulinerData.length} kuliner khas`;
    if (filtered.length === 0) {
        grid.innerHTML = emptyState('Belum ada kuliner khas untuk filter ini.');
        return;
    }

    filtered.forEach(k => {
        grid.innerHTML += `
            <div class="col-lg-4 col-md-6">
                <div class="card card-custom h-100">
                    <div class="card-img-wrapper">
                        <span class="badge bg-warning text-dark badge-floating">${esc(k.provinsi)}</span>
                        <img referrerpolicy="no-referrer" src="${esc(k.foto)}" alt="${esc(k.nama)}">
                    </div>
                    <div class="card-body p-3">
                        <small class="text-muted"><i class="bi bi-shop text-warning me-1"></i>${k.asal ? 'Asal: ' + esc(k.asal) : lokasiLabel(k)}</small>
                        <h5 class="fw-bold mb-2">${esc(k.nama)}</h5>
                        <p class="text-secondary small mb-0">${esc(k.desc)}</p>
                        ${mapsButton(k)}
                    </div>
                </div>
            </div>
        `;
    });
};

// ---------- Modal ringkasan (dari beranda) ----------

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
            if ((!prov || w.provinsi === prov) && `${w.nama} ${w.provinsi} ${w.kabupaten || ''}`.toLowerCase().includes(query)) {
                items.push({ ...w, tipe: 'Wisata', badgeBg: 'bg-success' });
            }
        });
    }

    if (tipe === 'semua' || tipe === 'kuliner') {
        kulinerData.forEach(k => {
            if ((!prov || k.provinsi === prov) && `${k.nama} ${k.provinsi} ${k.kabupaten || ''} ${k.asal || ''}`.toLowerCase().includes(query)) {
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
                        <img referrerpolicy="no-referrer" src="${esc(item.foto)}" alt="${esc(item.nama)}" style="width:100%; height:100%; object-fit:cover;">
                    </div>
                    <div class="p-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge ${item.badgeBg}">${item.tipe}</span>
                            <small class="text-muted" style="font-size:0.75rem;"><i class="bi bi-geo-alt text-danger me-1"></i>${esc(item.provinsi)}</small>
                        </div>
                        <strong class="d-block text-dark small text-truncate">${esc(item.nama)}</strong>
                        <p class="text-muted mb-1" style="font-size:0.75rem; line-height:1.2; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">${esc(item.desc)}</p>
                        <a href="${esc(mapsUrl(item))}" target="_blank" rel="noopener noreferrer" class="small text-decoration-none"><i class="bi bi-geo-alt-fill me-1"></i>Google Maps</a>
                    </div>
                </div>
            </div>
        `;
    });
};