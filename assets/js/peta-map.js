(window.__jsv = window.__jsv || {})['peta-map'] = 3;
// Peta Leaflet Sumatra (halaman peta.php): marker, popup, dan zoom ke wilayah

const DEFAULT_CENTER = [0.5, 101.5];
const DEFAULT_ZOOM = 6.5;

// Batas peta dikunci ke kawasan Sumatra & kepulauannya (Barat-Daya, Timur-Laut)
const boundsSumatra = L.latLngBounds(L.latLng(-6.5, 94.0), L.latLng(6.5, 109.0));

const map = L.map('map', {
    maxBounds: boundsSumatra,
    maxBoundsViscosity: 1.0,
    minZoom: 6,
    maxZoom: 17,
    zoomAnimation: true,
    zoomSnap: 0.25
}).setView(DEFAULT_CENTER, DEFAULT_ZOOM);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors',
    bounds: boundsSumatra
}).addTo(map);

const allMarkers = [];

function buildPopup(item) {
    const badgeClass = item.kategori === 'wisata' ? 'kat-wisata' : 'kat-kuliner';
    const imgHtml = item.foto ? `<img referrerpolicy="no-referrer" src="${esc(item.foto)}" alt="${esc(item.nama)}">` : '';
    return `
        <div class="popup-card">
            ${imgHtml}
            <span class="badge-kat ${badgeClass}">${esc(item.kategori)}</span>
            <h4 style="margin: 3px 0; font-size: 14px;">${esc(item.nama)}</h4>
            <small style="color: #666;">${esc(item.wilayah)}, ${esc(item.provinsi)}</small>
        </div>`;
}

let jumlahTampil = 0, jumlahRusak = 0, jumlahLuar = 0;

dataLokasi.forEach(item => {
    const lat = Number(item.lat), lng = Number(item.lng);
    if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
        jumlahRusak++;
        console.warn('Titik dilewati (koordinat tidak valid):', item.nama);
        return;
    }
    if (!boundsSumatra.contains([lat, lng])) {
        jumlahLuar++;
        console.warn('Titik di luar area peta Sumatra:', item.nama, lat, lng);
    }

    try {
        const marker = L.marker([lat, lng]).addTo(map).bindPopup(buildPopup(item));
        allMarkers.push({
            wilayah: String(item.wilayah || '').toLowerCase(),
            provinsi: String(item.provinsi || '').toLowerCase(),
            nama: String(item.nama || '').toLowerCase(),
            markerObj: marker
        });
        jumlahTampil++;
    } catch (err) {
        jumlahRusak++;
        console.warn('Titik gagal dibuat:', item.nama, err);
    }
});

// Ringkasan di panel kiri: membantu mengecek apakah semua data dari database tampil
const infoPeta = document.getElementById('peta-info');
if (infoPeta) {
    let teks = `Menampilkan ${jumlahTampil} dari ${dataLokasi.length} titik.`;
    if (jumlahLuar) teks += ` ${jumlahLuar} titik berada di luar area peta (cek koordinatnya).`;
    if (jumlahRusak) teks += ` ${jumlahRusak} titik dilewati karena koordinat tidak valid.`;
    infoPeta.textContent = teks;
}

function setPesanPeta(teks) {
    const el = document.getElementById('peta-pesan');
    if (el) el.textContent = teks || '';
}

// Zoom ke seluruh area sebuah provinsi ('' = kembali ke tampilan seluruh Sumatera)
window.zoomProvinsi = function(nama) {
    const q = (nama || '').trim().toLowerCase();
    setPesanPeta('');
    if (!q) {
        map.flyTo(DEFAULT_CENTER, DEFAULT_ZOOM, { duration: 1.2 });
        return;
    }

    const matched = allMarkers.filter(m => m.provinsi === q);
    if (matched.length > 0) {
        const group = L.featureGroup(matched.map(m => m.markerObj));
        map.flyToBounds(group.getBounds().pad(0.25), { animate: true, duration: 1.5, maxZoom: 9 });
        return;
    }

    // tidak ada titik: pakai titik tengah provinsi dari database
    const prov = sumateraProvinces.find(p => p.nama.toLowerCase() === q);
    if (prov) map.flyTo([prov.lat, prov.lng], 8, { duration: 1.5 });
};

// Zoom ke sebuah kabupaten/kota (kab = item dari kabupatenList), berdasarkan titik wisata/kuliner di wilayah itu
window.zoomKabupaten = function(kab, provNama) {
    const matched = allMarkers.filter(m =>
        (!provNama || m.provinsi === provNama.toLowerCase()) && cocokWilayahKab(m.wilayah, kab));

    if (matched.length === 0) {
        if (provNama) zoomProvinsi(provNama);
        setPesanPeta(`Belum ada titik wisata/kuliner di ${kab.label}.`);   // setelah zoomProvinsi agar tidak terhapus
        return;
    }
    setPesanPeta('');

    if (matched.length === 1) {
        map.flyTo(matched[0].markerObj.getLatLng(), 12, { duration: 1.5 });
        setTimeout(() => matched[0].markerObj.openPopup(), 1600);
        return;
    }
    const group = L.featureGroup(matched.map(m => m.markerObj));
    map.flyToBounds(group.getBounds().pad(0.3), { animate: true, duration: 1.5, maxZoom: 12 });
};

// Zoom ke kota/provinsi yang dicari (dipanggil dari filterMapMarkers di map-control.js)
window.zoomKota = function(kota, provinsi) {
    const queryKota = (kota || '').trim().toLowerCase();
    const queryProv = (provinsi || '').trim().toLowerCase();

    if (!queryKota && !queryProv) {
        map.flyTo(DEFAULT_CENTER, DEFAULT_ZOOM, { duration: 1.2 });
        return;
    }

    const matched = allMarkers.filter(m =>
        (queryKota === '' || m.wilayah.includes(queryKota) || m.nama.includes(queryKota)) &&
        (queryProv === '' || m.provinsi.includes(queryProv))
    );
    if (matched.length === 0) return;

    const group = L.featureGroup(matched.map(m => m.markerObj));
    map.flyToBounds(group.getBounds().pad(0.25), { animate: true, duration: 1.5, easeLinearity: 0.25 });

    if (matched.length === 1) {
        setTimeout(() => matched[0].markerObj.openPopup(), 1600);
    }
};

// Jika halaman dibuka dengan ?provinsi=... (dropdown sudah terisi dari PHP): isi daftar kabupaten & zoom
if ((document.getElementById('filterProvinsiMap')?.value || '') !== '') {
    setTimeout(onProvinsiMapChange, 300);
}