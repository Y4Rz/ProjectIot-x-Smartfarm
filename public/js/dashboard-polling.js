// Milik Bahtiar (H1H024006): polling realtime /api/sensor/latest tiap 2 detik
// Update kartu status AMAN/WASPADA/BAHAYA + parameter tanpa reload.
(async function () {
  const el = (id) => document.getElementById(id);
  async function tick() {
    try {
      const res = await fetch('/api/sensor/latest');
      const json = await res.json();
      const d = json.data;
      if (!d) return;
      el('status-text').textContent = d.status;
      el('val-gerak').textContent = d.gerakan ? 'TERDETEKSI' : 'TENANG';
      el('val-jarak').textContent = d.jarak_cm ?? 'null';
      el('val-alarm').textContent = d.alarm;
      el('val-lonceng').textContent = d.lonceng;
      el('nav-mode').textContent = d.mode;
      const card = el('status-card');
      card.className = card.className.replace(/status-(AMAN|WASPADA|BAHAYA)/, 'status-' + d.status);
      card.classList.remove('bg-green-600', 'bg-yellow-500', 'bg-red-600');
      card.classList.add(d.status === 'BAHAYA' ? 'bg-red-600' : d.status === 'WASPADA' ? 'bg-yellow-500' : 'bg-green-600');
    } catch (e) { console.warn('polling gagal', e); }
  }
  setInterval(tick, 2000); tick();
})();
