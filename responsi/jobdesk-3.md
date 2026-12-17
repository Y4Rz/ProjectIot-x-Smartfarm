# Jobdesk 3 — Bahtiar Rizqi Efendy (H1H024006): Frontend Dashboard & Dokumentasi

**Branch:** `feat/frontend-bahtiar`. Baca `inisialisasi.md` dulu.
**File milikmu:** `app/Http/Controllers/DashboardController.php`,
`resources/views/layouts/app.blade.php`, `dashboard.blade.php`,
`resources/views/partials/status-cards.blade.php`, `actuator-control.blade.php`,
`history-table.blade.php`, `public/js/dashboard-polling.js`,
`dashboard-chart.js`, `dashboard-control.js`, `routes/web.php`, `README.md`,
`responsi/*.md` (dokumen kelompok).

> Kondisi saat ini: dashboard jalan (polling 2 dtk + chart + kontrol) dan sudah
> dua kali revisi desain (hapus emoji nav, hapus spesifikasi hardware, hapus
> footer, tata ulang panel kontrol, tema gelap konsol). Target sesi ini:
> commit beratribut namamu di branch `feat/frontend-bahtiar`.

## Langkah 1 — Controller + layout

`DashboardController@index`: `$latest`, `$history(30)` kronologis, `$controls(10)`
agar first-paint berisi sebelum polling jalan.
`layouts/app.blade.php`: Tailwind CDN + Chart.js 4 + `meta csrf-token`; tema gelap
konsol (palet ink/panel/line/muted/leaf, font IBM Plex); CSS animasi status:
WASPADA berkedip 1,1 dtk, BAHAYA berdenyut 1 dtk; nav sticky dengan indikator
koneksi live/offline + badge `#nav-mode`.
**Commit:** `feat: DashboardController + layout Tailwind`

## Langkah 2 — Partial status + kontrol

`status-cards`: kartu utama `data-status` (AMAN/WASPADA/BAHAYA mengubah warna
+ animasi) + 5 tile (PIR, jarak cm/null, LED ON/BLINK/OFF, buzzer ACTIVE/OFF, lonceng ON/OFF).
`actuator-control`: mode AUTO/MANUAL + per baris aktuator (Buzzer/LED/Lonceng x ON/OFF,
tombol ON berwarna, OFF redup). Class `btn-act` wajib di 6 tombol — tanpa itu
`dashboard-control.js` tidak mengirim apa pun (bug yang pernah terjadi).
`routes/web.php`: `GET /` + 2 POST titipan Lulu (`/control/mode`, `/control/actuator`).
**Commit:** `feat: partial status + panel kontrol`

## Langkah 3 — JS realtime

- `dashboard-polling.js`: fetch `/api/sensor/latest` tiap 2 dtk; update status card
  (`data-status`), deskripsi, waktu update, 5 tile, indikator koneksi, `#nav-mode`.
- `dashboard-chart.js`: fetch `/api/sensor/history?limit=50`; line Chart.js tema gelap,
  garis putus-putus ambang 50 cm, `spanGaps:false` (null = garis putus, sesuai gagal baca).
- `dashboard-control.js`: POST `/control/mode|actuator` + `X-CSRF-TOKEN`, tampilkan
  `pesan` di `#control-msg`.
**Commit:** `feat: polling + chart threshold 50 + kontrol CSRF`

## Langkah 4 — Tabel riwayat + dokumentasi

`history-table`: 2 tabel berdampingan (`sensor_logs` 7 kolom, `control_logs` 4 kolom),
nilai enum ditampilkan sebagai badge berwarna.
`README.md` + `responsi/inisialisasi.md` + `jobdesk-1/2/3.md`: arsitektur, kontrak
MQTT/route/tabel, pembagian file & branch.
**Commit:** `feat: tabel riwayat + dokumentasi responsi`

## Verifikasi

```bash
# buka http://127.0.0.1:8000 — first-paint berisi, indikator nav "live"
# klik Buzzer ON -> #control-msg sukses + baris baru di control_logs + payload di MQTT Explorer
# tekan tangan <50 cm -> kartu merah BAHAYA berdenyut + grafik turun di bawah garis 50
# matikan worker -> indikator tetap live tapi angka tidak bergerak (polling tetap jalan)
```

## Checklist

- [ ] Branch `feat/frontend-bahtiar` berisi 4 commit beratribut Bahtiar
- [ ] First-paint berisi (tidak kosong sebelum polling)
- [ ] WASPADA berkedip, BAHAYA berdenyut, warna ikut `data-status`
- [ ] Grafik ada garis ambang 50, null terputus (`spanGaps:false`)
- [ ] Tombol kontrol mengirim POST (class `btn-act` lengkap)
- [ ] Merge terakhir via PR, 1 approve
