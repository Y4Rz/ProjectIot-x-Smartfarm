# jobdesk-3 — Bahtiar Rizqi Efendy (H1H024006): Frontend Dashboard & Dokumentasi

**Fitur milikmu: dashboard realtime (status, grafik, kontrol, riwayat) + README + responsi**

**Branch:** `jobdesk-3` (mulai: `git checkout main && git pull && git checkout jobdesk-3`;
merge via PR setelah checklist hijau — kamu merge TERAKHIR setelah jobdesk-1 & 2).
Baca `inisialisasi.md` dulu, terutama kontrak bagian 3.

**File milikmu (jangan sentuh file lain):**
`app/Http/Controllers/DashboardController.php`,
`resources/views/layouts/app.blade.php`, `resources/views/dashboard.blade.php`,
`resources/views/partials/status-cards.blade.php`, `actuator-control.blade.php`,
`history-table.blade.php`, `public/js/dashboard-polling.js`,
`dashboard-chart.js`, `dashboard-control.js`, `routes/web.php`, `README.md`,
`responsi/*.md`.

## Langkah 1 — Controller + layout

`DashboardController@index`: `$latest`, `$history(30)` kronologis
(`...->reverse()->values()`), `$controls(10)` — agar first-paint berisi sebelum
polling jalan.

`layouts/app.blade.php`: Tailwind CDN + Chart.js 4 + `meta csrf-token`; tema gelap
konsol (palet ink/panel/line/muted/leaf, IBM Plex); animasi status di CSS:
WASPADA berkedip, BAHAYA berdenyut (kunci warna pada `data-status` di `#status-card`);
nav sticky dengan indikator koneksi (`#conn-dot` live/offline) + badge `#nav-mode`.

**Commit:** `feat: DashboardController + layout Tailwind` → push boleh.

## Langkah 2 — Partial status + kontrol

`status-cards.blade.php`: kartu utama `#status-card[data-status]` (dot + `#status-text`
+ `#status-desc` + `#status-time`) dan 5 tile `#val-gerak`, `#val-jarak`,
`#val-led`, `#val-alarm`, `#val-lonceng`. ID inilah kontrak dengan JS polling —
jangan diubah tanpa mengubah JS-nya juga.

`actuator-control.blade.php`: tombol mode `.btn-mode` (AUTO/MANUAL) dan 6 tombol
aktuator `.btn-act` (buzzer/led/lonceng × ON/OFF). **Class `.btn-act` wajib ada di
keenam tombol** — tanpa itu listener `dashboard-control.js` tidak mengirim apa pun
(bug yang pernah terjadi).

`routes/web.php`: `GET /` + 2 POST titipan Lulu (`/control/mode`, `/control/actuator`).

**Commit:** `feat: partial status + panel kontrol` → push boleh.

## Langkah 3 — JS realtime

- `dashboard-polling.js`: fetch `/api/sensor/latest` tiap 2 dtk; update
  `data-status`, teks status, deskripsi, waktu, 5 tile, indikator koneksi,
  `#nav-mode`. Fetch gagal -> indikator "offline", polling tetap jalan.
- `dashboard-chart.js`: fetch `/api/sensor/history?limit=50`; Chart.js line tema
  gelap; `spanGaps:false` (null = garis putus, sesuai gagal baca); garis putus-putus
  ambang 50 cm dari `threshold.near_cm`.
- `dashboard-control.js`: POST `/control/mode|actuator` + header `X-CSRF-TOKEN`
  (dari `meta csrf-token`); tampilkan `pesan` di `#control-msg`.

**Commit:** `feat: polling + chart threshold 50 + kontrol CSRF` → push boleh.

## Langkah 4 — Tabel riwayat + dokumentasi

`history-table.blade.php`: 2 tabel berdampingan (`sensor_logs` 7 kolom +
`control_logs` 4 kolom), enum sebagai badge berwarna.

`README.md`: arsitektur, komponen/pin, kontrak MQTT & endpoint, cara menjalankan.
`responsi/inisialisasi.md` + `jobdesk-1/2/3.md`: pembagian kerja & alur git.

**Commit:** `feat: tabel riwayat + dokumentasi responsi` → push boleh.

## Verifikasi (cek wajib sebelum merge)

```bash
# sintaks blade via render sungguhan:
Invoke-WebRequest http://127.0.0.1:8000/            # 200

# asset terkirim:
(Invoke-WebRequest http://127.0.0.1:8000/js/dashboard-polling.js).StatusCode   # 200
(Invoke-WebRequest http://127.0.0.1:8000/js/dashboard-chart.js).StatusCode     # 200
(Invoke-WebRequest http://127.0.0.1:8000/js/dashboard-control.js).StatusCode   # 200

# tombol kontrol benar-benar mengirim (bukan mati):
# klik Buzzer ON -> #control-msg sukses + baris baru di /api/control/logs
```

Tes visual: tangan < 50 cm di depan sensor -> kartu merah BAHAYA berdenyut +
grafik turun di bawah garis 50; tangan dijauhkan -> kembali WASPADA/AMAN.
Matikan worker -> indikator tetap live tapi angka diam (polling tetap jalan).

## Checklist serah terima

- [ ] First-paint berisi (tidak kosong sebelum polling)
- [ ] WASPADA berkedip, BAHAYA berdenyut (warna ikut `data-status`)
- [ ] Grafik ada garis ambang 50, null terputus (`spanGaps:false`)
- [ ] Keenam tombol `.btn-act` mengirim POST; `#control-msg` menampilkan pesan
- [ ] Indikator koneksi nav berubah live/offline sesuai kondisi worker
- [ ] Halaman 200 + 3 JS 200 dari laptop bersih (bukan cuma laptop-mu)
- [ ] Commit di branch `jobdesk-3` dari akun GitHub-mu sendiri
- [ ] Merge ke `main` via PR TERAKHIR, 1 approve teman
