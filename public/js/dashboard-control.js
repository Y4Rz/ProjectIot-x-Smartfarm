// Milik Bahtiar: kirim POST kontrol (mode + aktuator) dengan CSRF Laravel
(function () {
  const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const msg = document.getElementById('control-msg');
  async function post(url, body) {
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
      body: JSON.stringify(body),
    });
    const json = await res.json();
    if (msg) msg.textContent = json.pesan || JSON.stringify(json);
    return json;
  }
  document.querySelectorAll('.btn-mode').forEach((b) =>
    b.addEventListener('click', () => post('/control/mode', { mode: b.dataset.mode }))
  );
  document.querySelectorAll('.btn-act').forEach((b) =>
    b.addEventListener('click', () => post('/control/actuator', { device: b.dataset.device, state: b.dataset.state }))
  );
})();
