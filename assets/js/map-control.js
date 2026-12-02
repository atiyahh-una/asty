// Kontrol peta (iframe peta.php) - kirim pencarian/filter lewat postMessage

window.filterMapMarkers = function() {
    const searchVal = (document.getElementById('searchMap')?.value || '').trim();
    const provVal = (document.getElementById('filterProvinsiMap')?.value || '').trim();
    const iframeEl = document.getElementById('petaIframe');

    if (iframeEl && iframeEl.contentWindow) {
        iframeEl.contentWindow.postMessage({
            type: 'ZOOM_KOTA',
            kota: searchVal,
            provinsi: provVal
        }, window.location.origin);
    }
};

window.closeModalAndGoMap = function(provNama) {
    const modal = bootstrap.Modal.getInstance(document.getElementById('provincesModal'));
    if (modal) modal.hide();

    switchTab('peta');
    setTimeout(() => {
        const select = document.getElementById('filterProvinsiMap');
        if (select) {
            select.value = provNama;
            filterMapMarkers();
        }
    }, 300);
};