(window.__jsv = window.__jsv || {})['core'] = 3;
// Fungsi inti: navigasi antarhalaman, mode gelap, helper umum

function esc(value) {
    return String(value ?? '').replace(/[&<>"']/g, ch => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[ch]));
}

// Setiap menu adalah file PHP sendiri
const HALAMAN = {
    beranda: 'index.php',
    peta: 'peta.php',
    komoditas: 'komoditas.php',
    pariwisata: 'wisata-kuliner.php'
};

window.switchTab = function(tabId) {
    window.location.href = HALAMAN[tabId] || 'index.php';
};

function terapkanIkonTema() {
    const btn = document.getElementById('btnDarkMode');
    if (!btn) return;
    const gelap = document.documentElement.getAttribute('data-bs-theme') === 'dark';
    btn.innerHTML = gelap ? '<i class="bi bi-sun"></i>' : '<i class="bi bi-moon-stars"></i>';
}

window.toggleDarkMode = function() {
    const html = document.documentElement;
    const jadiGelap = html.getAttribute('data-bs-theme') !== 'dark';
    html.setAttribute('data-bs-theme', jadiGelap ? 'dark' : 'light');
    try { localStorage.setItem('tema', jadiGelap ? 'dark' : 'light'); } catch (e) {}   // diingat antarhalaman
    terapkanIkonTema();
};
terapkanIkonTema();

window.closeModalAndGoTab = function(modalId, tabId) {
    const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
    if (modal) modal.hide();
    switchTab(tabId);
};