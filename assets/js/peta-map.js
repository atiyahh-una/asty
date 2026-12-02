// Peta Leaflet Sumatra: marker, popup, dan penerima pesan dari halaman induk

function esc(value) {
    return String(value ?? '').replace(/[&<>"']/g, ch => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[ch]));
}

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
    const imgHtml = item.foto ? `<img src="${esc(item.foto)}" alt="${esc(item.nama)}">` : '';
    return `
        <div class="popup-card">
            ${imgHtml}
            <span class="badge-kat ${badgeClass}">${esc(item.kategori)}</span>
            <h4 style="margin: 3px 0; font-size: 14px;">${esc(item.nama)}</h4>
            <small style="color: #666;">${esc(item.wilayah)}, ${esc(item.provinsi)}</small>
        </div>`;
}

dataLokasi.forEach(item => {
    const marker = L.marker([item.lat, item.lng]).addTo(map).bindPopup(buildPopup(item));
    allMarkers.push({
        wilayah: item.wilayah.toLowerCase(),
        provinsi: item.provinsi.toLowerCase(),
        nama: item.nama.toLowerCase(),
        markerObj: marker
    });
});

// Pesan dari halaman induk (index.php): zoom ke kota/provinsi yang dicari
window.addEventListener('message', function(event) {
    if (event.origin !== window.location.origin) return;
    const data = event.data;
    if (!data || data.type !== 'ZOOM_KOTA') return;

    const queryKota = (data.kota || '').trim().toLowerCase();
    const queryProv = (data.provinsi || '').trim().toLowerCase();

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
});