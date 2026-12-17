// Milik Bahtiar (H1H024006): polling realtime /api/sensor/latest tiap 2 detik
// Update kartu status AMAN/WASPADA/BAHAYA + parameter tanpa reload.
(async function () {
  const el = (id) => document.getElementById(id);
  const desc = {
    AMAN: 'Tidak ada gerakan — semua aktuator mati',
    WASPADA: 'Gerakan terdeteksi > 50 cm — LED berkedip',
    BAHAYA: 'Hama ≤ 50 cm — buzzer & lonceng aktif',
  };

  function setConn(ok) {
    const dot = el('conn-dot'), text = el('conn-text');
    if (!dot || !text) return;
    dot.dataset.on = ok ? '1' : '0';
    text.textContent = ok ? 'live' : 'offline';
  }

  async function tick() {
    try {
      const res = await fetch('/api/sensor/latest');
      const json = await res.json();
      const d = json.data;
      if (!d) { setConn(false); return; }
      setConn(true);

      const card = el('status-card');
      card.dataset.status = d.status;
      el('status-text').textContent = d.status;
      el('status-desc').textContent = desc[d.status] ?? '';
      const t = el('status-time');
      if (t) t.textContent = new Date(d.created_at).toLocaleTimeString('id-ID');

      el('val-gerak').textContent = d.gerakan ? 'TERDETEKSI' : 'TENANG';
      el('val-gerak').dataset.state = d.gerakan ? '1' : '0';

      const jarak = d.jarak_cm;
      const elJarak = el('val-jarak');
      elJarak.textContent = jarak === null || jarak === undefined ? 'null' : jarak + ' cm';
      elJarak.dataset.near = jarak !== null && jarak <= 50 ? '1' : '0';

      el('val-led').textContent = d.status === 'BAHAYA' ? 'ON' : (d.status === 'WASPADA' ? 'BLINK' : 'OFF');
      el('val-alarm').textContent = d.alarm;
      el('val-alarm').dataset.state = d.alarm;
      el('val-lonceng').textContent = d.lonceng;
      el('val-lonceng').dataset.state = d.lonceng;
      el('nav-mode').textContent = d.mode;
    } catch (e) { setConn(false); console.warn('polling gagal', e); }
  }
  setInterval(tick, 2000); tick();
})();
