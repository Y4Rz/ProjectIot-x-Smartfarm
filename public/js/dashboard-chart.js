// Milik Bahtiar: grafik Chart.js riwayat jarak + garis ambang 50 cm (tema gelap)
(async function () {
  const ctx = document.getElementById('chart-jarak');
  if (!ctx || typeof Chart === 'undefined') return;
  const res = await fetch('/api/sensor/history?limit=50');
  const json = await res.json();
  const items = json.data.items || [];
  const labels = items.map((x) => new Date(x.created_at).toLocaleTimeString('id-ID'));
  const values = items.map((x) => x.jarak_cm); // null = gap (putus), sesuai firmware
  const css = getComputedStyle(document.documentElement);
  const muted = css.getPropertyValue('--muted').trim() || '#8fa096';
  const leaf = css.getPropertyValue('--aman').trim() || '#3ddc84';
  const bahaya = css.getPropertyValue('--bahaya').trim() || '#f87171';

  new Chart(ctx, {
    type: 'line',
    data: { labels, datasets: [
      { label: 'Jarak (cm)', data: values, spanGaps: false, tension: 0.25,
        borderColor: leaf, borderWidth: 1.5, pointRadius: 0, pointHitRadius: 8,
        fill: true, backgroundColor: 'rgba(61,220,132,.06)' },
      { label: 'Ambang BAHAYA 50 cm', data: labels.map(() => 50), borderDash: [6, 4],
        borderColor: bahaya, borderWidth: 1, pointRadius: 0 },
    ]},
    options: {
      plugins: { legend: { labels: { color: muted, boxWidth: 16, boxHeight: 2, font: { size: 11 } } } },
      scales: {
        x: { ticks: { color: muted, maxTicksLimit: 8, font: { size: 10 } }, grid: { color: 'rgba(36,49,42,.6)' } },
        y: { min: 0, max: 200, ticks: { color: muted, font: { size: 10 } }, grid: { color: 'rgba(36,49,42,.6)' } },
      },
    },
  });
})();
