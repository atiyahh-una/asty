(window.__jsv = window.__jsv || {})['map-control'] = 3;
// Kontrol peta di halaman peta.php: filter provinsi -> daftar kabupaten -> zoom.
// Fungsi zoom (zoomKota, zoomProvinsi, zoomKabupaten) ada di peta-map.js.

// "Kabupaten Aceh Barat" / "Kota Medan" -> nama tanpa awalan, untuk pencocokan
function namaInti(teks) {
    return String(teks || '').toLowerCase().replace(/^(kabupaten|kab\.?|kota)\s+/, '').trim();
}

// Kabupaten/kota (di satu provinsi) yang cocok dengan teks wilayah sebuah titik peta.
// Urutan pencocokan: label persis -> nama inti persis -> nama inti berakhiran sama ("Anambas" ~ "Kepulauan Anambas").
// Tahap berikutnya hanya dipakai bila tahap sebelumnya tidak menemukan apa pun,
// sehingga "Rejang Lebong" tidak ikut dihitung sebagai "Lebong".
function kabupatenDariWilayah(wilayah, provId) {
    const daftar = kabupatenList.filter(k => k.provId === provId);
    const w = String(wilayah || '').toLowerCase().trim();
    const wi = namaInti(w);

    let hasil = daftar.filter(k => k.label.toLowerCase() === w);
    if (!hasil.length) hasil = daftar.filter(k => namaInti(k.label) === wi);
    if (!hasil.length) hasil = daftar.filter(k => namaInti(k.label).endsWith(' ' + wi) || wi.endsWith(' ' + namaInti(k.label)));
    return hasil;
}

// Apakah wilayah sebuah titik peta termasuk kabupaten/kota ini? (kab = item dari kabupatenList)
window.cocokWilayahKab = function(wilayah, kab) {
    return kabupatenDariWilayah(wilayah, kab.provId).some(k => k.id === kab.id);
};

function provinsiTerpilihMap() {
    const nama = document.getElementById('filterProvinsiMap')?.value || '';
    return sumateraProvinces.find(p => p.nama === nama) || null;
}

function jumlahTitik(prov, kab) {
    return dataLokasi.filter(l => l.provinsi === prov.nama && cocokWilayahKab(l.wilayah, kab)).length;
}

function tampilkanDaftarKabupatenPeta(prov) {
    const box = document.getElementById('daftar-kabupaten-peta');
    if (!box) return;
    if (!prov) { box.innerHTML = ''; return; }

    const daftar = kabupatenList.filter(k => k.provId === prov.id);
    box.innerHTML = `
        <div class="small fw-bold text-primary mb-1"><i class="bi bi-buildings me-1"></i>${esc(daftar.length)} Kabupaten/Kota di ${esc(prov.nama)}</div>
        <div class="list-group list-group-flush border rounded small" style="max-height: 230px; overflow-y: auto;">
            ${daftar.map(k => {
                const n = jumlahTitik(prov, k);
                return `<button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-1 px-2" data-kab="${esc(k.id)}" onclick="pilihKabupatenPeta(${Number(k.id)})">
                            <span>${esc(k.label)}</span>
                            <span class="badge ${n ? 'bg-success' : 'bg-secondary'} rounded-pill" title="Jumlah titik wisata/kuliner di peta">${n}</span>
                        </button>`;
            }).join('')}
        </div>`;
}

function tandaiKabupatenAktif(id) {
    document.querySelectorAll('#daftar-kabupaten-peta [data-kab]').forEach(el => {
        el.classList.toggle('active', Number(el.dataset.kab) === id);
    });
}

// Dipanggil saat provinsi dipilih: isi dropdown + daftar kabupaten, lalu peta langsung zoom ke provinsi
window.onProvinsiMapChange = function() {
    const prov = provinsiTerpilihMap();
    const selKab = document.getElementById('filterKabupatenMap');
    const pesan = document.getElementById('peta-pesan');
    if (pesan) pesan.textContent = '';

    selKab.length = 1;
    selKab.value = '';

    if (!prov) {
        selKab.options[0].text = '-- Pilih provinsi dulu --';
        selKab.disabled = true;
        tampilkanDaftarKabupatenPeta(null);
        if (window.zoomProvinsi) zoomProvinsi('');
        return;
    }

    selKab.options[0].text = '-- Semua Kabupaten/Kota --';
    kabupatenList.filter(k => k.provId === prov.id).forEach(k => selKab.add(new Option(k.label, k.id)));
    selKab.disabled = false;
    tampilkanDaftarKabupatenPeta(prov);
    if (window.zoomProvinsi) zoomProvinsi(prov.nama);
};

// Dipanggil saat kabupaten/kota dipilih (dropdown atau klik daftar)
window.onKabupatenMapChange = function() {
    const prov = provinsiTerpilihMap();
    const id = Number(document.getElementById('filterKabupatenMap')?.value) || 0;
    tandaiKabupatenAktif(id);

    if (!id) {
        if (window.zoomProvinsi && prov) zoomProvinsi(prov.nama);
        return;
    }
    const kab = kabupatenList.find(k => k.id === id);
    if (kab && window.zoomKabupaten) zoomKabupaten(kab, prov ? prov.nama : '');
};

window.pilihKabupatenPeta = function(id) {
    document.getElementById('filterKabupatenMap').value = String(id);
    onKabupatenMapChange();
};

// Pencarian teks bebas (kotak "Cari Provinsi / Kabupaten")
window.filterMapMarkers = function() {
    const kota = (document.getElementById('searchMap')?.value || '').trim();
    const provinsi = (document.getElementById('filterProvinsiMap')?.value || '').trim();
    if (window.zoomKota) zoomKota(kota, provinsi);
};

// Dari daftar provinsi di beranda: buka peta.php dengan provinsi terpilih
window.closeModalAndGoMap = function(provNama) {
    const modal = bootstrap.Modal.getInstance(document.getElementById('provincesModal'));
    if (modal) modal.hide();
    window.location.href = 'peta.php?provinsi=' + encodeURIComponent(provNama);
};