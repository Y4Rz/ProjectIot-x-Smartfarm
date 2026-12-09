// Milik Bahtiar: grafik Chart.js riwayat jarak + garis ambang 50 cm
(async function () {
  const ctx = document.getElementById('chart-jarak');
  if (!ctx || typeof Chart === 'undefined') return;
  const res = await fetch('/api/sensor/history?limit=50');
  const json = await res.json();
  const items = json.data.items || [];
  const labels = items.map((x) => new Date(x.created_at).toLocaleTimeString('id-ID'));
  const values = items.map((x) => x.jarak_cm); // null = gap (putus), sesuai firmware
  new Chart(ctx, {
    type: 'line',
    data: { labels, datasets: [
      { label: 'Jarak (cm)', data: values, spanGaps: false, tension: 0.2 },
      { label: 'Ambang BAHAYA 50 cm', data: labels.map(() => 50), borderDash: [6, 4], pointRadius: 0 },
    ]},
    options: { scales: { y: { min: 0, max: 200 } } },
  });
})();
