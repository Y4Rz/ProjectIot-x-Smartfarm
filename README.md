# Smart Hama — Monitoring & Pengusir Hama Berbasis IoT

Sistem deteksi dan pengusiran hama dengan ESP32 (sensor PIR + ultrasonik HC-SR04),
broker MQTT HiveMQ, dan dashboard web Laravel. Telemetry masuk 1x/detik lewat MQTT,
disimpan ke database, ditampilkan realtime di dashboard, dan perintah kontrol
dikirim balik ke alat lewat topik MQTT yang sama.

## 👥 Tim (Universitas Jenderal Soedirman)

| Anggota | NIM | Bidang | Branch |
|---|---|---|---|
| Lulu Waskito Adi | H1H024001 | Backend MQTT bridge & kontrol aktuator | `feat/mqtt-lulu` |
| Muhammad Faizal Khabibi | H1H024003 | Database & REST API | `feat/db-api-faizal` |
| Bahtiar Rizqi Efendy | H1H024006 | Frontend dashboard & dokumentasi | `feat/frontend-bahtiar` |

Pembagian teknis per langkah: [`responsi/inisialisasi.md`](responsi/inisialisasi.md)
lalu [`responsi/jobdesk-1.md`](responsi/jobdesk-1.md) (Lulu),
[`responsi/jobdesk-2.md`](responsi/jobdesk-2.md) (Faizal),
[`responsi/jobdesk-3.md`](responsi/jobdesk-3.md) (Bahtiar).

## 🌿 Alur git (3 laptop berbeda)

Tiap anggota clone repo, setup `.env` + database sendiri, kerja di branch
`jobdesk-1/2/3`, commit dari akun GitHub masing-masing, push, lalu merge via
Pull Request (1 approve teman) dengan urutan **jobdesk-2 → jobdesk-1 → jobdesk-3**.
Detail lengkap di [`responsi/inisialisasi.md`](responsi/inisialisasi.md) bagian 2, 4, 5.

## 🏗️ Arsitektur

```text
ESP32 + sensor/aktuator ──publish 1 dtk──> HiveMQ broker ──> Worker Laravel (mqtt:subscribe-hama)
        ▲                                          │                  │
        │                                      MQTT Explorer      sensor_logs
        └──subscribe kontrol──────────────────────┘<──publish kontrol── Laravel HTTP (blade + REST API)
```

## 🔌 Komponen & Pin (ESP32 DevKit 30)

| Komponen | GPIO | Keterangan |
|---|---|---|
| PIR HC-SR501 | 27 | Warmup 30 dtk, penahan gerak 3 dtk |
| HC-SR04 TRIG | 18 | Median 3x, valid 2–400 cm |
| HC-SR04 ECHO | 19 (+R 1kΩ) | `pulseIn` maks 30 ms |
| LED Merah | 26 (+R 220Ω) | ON / blink 500 ms / OFF |
| Buzzer pasif | 14 | Low-level trigger, 2500 Hz, idle HIGH |
| Servo SG90 | 33 | Diam 90°, ayun 60°–120° saat BAHAYA |

Logika status: tanpa gerakan = **AMAN**; gerakan + jarak > 50 cm = **WASPADA**
(LED berkedip); gerakan + jarak ≤ 50 cm = **BAHAYA** (LED + buzzer + servo).
Keluar BAHAYA jika jarak > 55 cm (histeresis 5 cm).

## 📡 Komunikasi MQTT — broker `broker.hivemq.com:1883`

| Arah | Topik | Contoh payload |
|---|---|---|
| ESP32 → Laravel (1 dtk) | `pertanian/hama/status` | `{"gerakan":true,"jarak_cm":32.5,"status":"BAHAYA","alarm":"ACTIVE","lonceng":"ON","mode":"AUTO"}` |
| Laravel → ESP32 | `pertanian/hama/kontrol` | `{"mode":"MANUAL"}` atau `{"buzzer":"ON"}` |

Firmware otomatis pindah ke MANUAL saat menerima perintah aktuator.

## 🔗 Endpoint

| Method | Endpoint | Pemilik | Fungsi |
|---|---|---|---|
| GET | `/` | Bahtiar | Dashboard Blade |
| POST | `/control/mode` | Lulu | `{mode: AUTO\|MANUAL}` |
| POST | `/control/actuator` | Lulu | `{device: buzzer\|led\|lonceng, state: ON\|OFF}` |
| GET | `/api/sensor/latest` | Faizal | Data terbaru |
| GET | `/api/sensor/history?limit=50` | Faizal | Riwayat + `threshold{near_cm:50, far_cm:55}` |
| GET | `/api/control/logs?limit=20` | Faizal | Audit perintah |

## 🚀 Menjalankan

```bash
composer install
cp .env.example .env      # isi DB + MQTT_HOST/PORT, jangan commit .env
php artisan key:generate
php artisan migrate
php artisan serve                  # terminal 1 -> http://127.0.0.1:8000
php artisan mqtt:subscribe-hama    # terminal 2, worker telemetry
```

> Database: target produksi PostgreSQL (`DB_CONNECTION=pgsql`), pengembangan lokal
> memakai SQLite (file `smart_hama`). Jalankan **satu** server dan **satu** worker
> saja — proses dobel membuat setiap telemetry tercatat 2x.

## 📌 Status

- ✅ Migration + model + 3 REST API
- ✅ Bridge MQTT (subscribe status, publish kontrol) + worker auto-reconnect
- ✅ Dashboard polling 2 dtk + grafik Chart.js + panel kontrol (CSRF)
- ⏳ Pindah ke PostgreSQL saat tersedia (skema sudah kompatibel)
- ⏳ Kalibrasi ultrasonik lapangan (`jarak_cm=null` = tidak ada echo: cek wiring TRIG 18 / ECHO 19)
