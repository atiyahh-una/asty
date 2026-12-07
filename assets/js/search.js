(window.__jsv = window.__jsv || {})['search'] = 3;
// Pencarian global

window.showGlobalSearchModal = function() {
    const searchInput = document.getElementById('globalSearchInput');
    if (searchInput) searchInput.value = '';
    executeGlobalSearch();
    const modal = new bootstrap.Modal(document.getElementById('globalSearchModal'));
    modal.show();
    setTimeout(() => document.getElementById('globalSearchInput')?.focus(), 400);
};

window.executeGlobalSearch = function() {
    const query = (document.getElementById('globalSearchInput')?.value || '').toLowerCase();
    const resultsContainer = document.getElementById('globalSearchResults');
    resultsContainer.innerHTML = '';

    let results = [];

    // Search Provinces
    sumateraProvinces.forEach(p => {
        if (!query || p.nama.toLowerCase().includes(query) || (p.komoditasUtama || '').toLowerCase().includes(query)) {
            results.push({
                title: p.nama,
                category: 'Provinsi',
                badgeBg: 'bg-primary',
                subText: `Komoditas: ${p.komoditasUtama}`,
                action: () => {
                    bootstrap.Modal.getInstance(document.getElementById('globalSearchModal'))?.hide();
                    openProvinceDetail(p.id);
                }
            });
        }

        // Search Regencies
        p.kabupaten.forEach(k => {
            if (!query || k.toLowerCase().includes(query)) {
                results.push({
                    title: k,
                    category: `Kabupaten/Kota (${p.nama})`,
                    badgeBg: 'bg-success',
                    subText: `Provinsi ${p.nama}`,
                    action: () => {
                        bootstrap.Modal.getInstance(document.getElementById('globalSearchModal'))?.hide();
                        openProvinceDetail(p.id);
                    }
                });
            }
        });
    });

    // Search Commodities
    komoditasData.forEach(k => {
        if (!query || k.nama.toLowerCase().includes(query) || k.kategori.toLowerCase().includes(query)) {
            results.push({
                title: k.nama,
                category: `Komoditas (${k.kategori})`,
                badgeBg: 'bg-warning text-dark',
                subText: `Produksi: ${k.produksi} - Sentra: ${k.top}`,
                action: () => {
                    bootstrap.Modal.getInstance(document.getElementById('globalSearchModal'))?.hide();
                    switchTab('komoditas');
                }
            });
        }
    });

    // Search Tourism
    wisataData.forEach(w => {
        if (!query || w.nama.toLowerCase().includes(query) || w.provinsi.toLowerCase().includes(query)) {
            results.push({
                title: w.nama,
                category: `Wisata (${w.provinsi})`,
                badgeBg: 'bg-info text-white',
                subText: w.desc,
                action: () => {
                    bootstrap.Modal.getInstance(document.getElementById('globalSearchModal'))?.hide();
                    switchTab('pariwisata');
                }
            });
        }
    });

    // Search Culinary
    kulinerData.forEach(k => {
        if (!query || k.nama.toLowerCase().includes(query) || k.provinsi.toLowerCase().includes(query)) {
            results.push({
                title: k.nama,
                category: `Kuliner (${k.provinsi})`,
                badgeBg: 'bg-danger text-white',
                subText: k.desc,
                action: () => {
                    bootstrap.Modal.getInstance(document.getElementById('globalSearchModal'))?.hide();
                    switchTab('pariwisata');
                }
            });
        }
    });

    if (results.length === 0) {
        resultsContainer.innerHTML = `<div class="col-12 text-center text-muted py-4"><i class="bi bi-search fs-2 d-block mb-2"></i>Tidak ada hasil pencarian untuk "${esc(query)}".</div>`;
        return;
    }

    results.slice(0, 15).forEach((item, index) => {
        const card = document.createElement('div');
        card.className = 'col-12';
        card.innerHTML = `
            <div class="card card-custom p-2 px-3 border border-light-subtle d-flex flex-row justify-content-between align-items-center" style="cursor: pointer;">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge ${item.badgeBg}">${esc(item.category)}</span>
                        <strong class="text-dark">${esc(item.title)}</strong>
                    </div>
                    <p class="text-muted small mb-0 text-truncate" style="max-width: 500px;">${esc(item.subText)}</p>
                </div>
                <button class="btn btn-sm btn-outline-primary">Akses <i class="bi bi-arrow-right ms-1"></i></button>
            </div>
        `;
        card.onclick = item.action;
        resultsContainer.appendChild(card);
    });
};