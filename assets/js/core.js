// Fungsi inti: pindah tab, mode gelap, helper umum

function esc(value) {
    return String(value ?? '').replace(/[&<>"']/g, ch => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[ch]));
}

window.switchTab = function(tabId) {
    document.querySelectorAll('.content-section').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.navbar-nav .nav-link').forEach(el => el.classList.remove('active'));

    const target = document.getElementById(`section-${tabId}`);
    if (target) target.style.display = 'block';

    const btn = document.getElementById(`tab-${tabId}-btn`);
    if (btn) btn.classList.add('active');

    if (tabId === 'komoditas') renderKomoditasList();
    if (tabId === 'pariwisata') { renderWisataList(); renderKulinerList(); }
    window.scrollTo(0, 0);
};

window.toggleDarkMode = function() {
    const html = document.documentElement;
    const btn = document.getElementById('btnDarkMode');
    if (html.getAttribute('data-bs-theme') === 'dark') {
        html.setAttribute('data-bs-theme', 'light');
        btn.innerHTML = '<i class="bi bi-moon-stars"></i>';
    } else {
        html.setAttribute('data-bs-theme', 'dark');
        btn.innerHTML = '<i class="bi bi-sun"></i>';
    }
};

window.closeModalAndGoTab = function(modalId, tabId) {
    const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
    if (modal) modal.hide();
    switchTab(tabId);
};