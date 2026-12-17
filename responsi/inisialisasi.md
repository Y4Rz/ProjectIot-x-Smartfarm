# 00 — Inisialisasi Proyek & Aturan Kelompok

Dibaca semua anggota sebelum commit. Tujuannya: environment sama, kontrak JSON sama,
branch tidak tabrakan. Aplikasi: **Smart Hama** (Laravel + PostgreSQL + HiveMQ).
Folder repo aktif: `dashboardiotsf-laravel` (semua `php artisan ...` dijalankan di sini).

## 1. Dependency (wajib sama)

| Tools | Versi |
|---|---|
| PHP | >= 8.2 (`php -v`; kami pakai 8.5 Laragon) |
| Composer | >= 2 (`composer --version`) |
| PostgreSQL | >= 14, database `smart_hama` (lokal sementara SQLite file `smart_hama`) |
| Laravel | 11.x |
| Library MQTT | `php-mqtt/client` (`composer require php-mqtt/client`) |
| Broker | `broker.hivemq.com:1883` (tanpa TLS) |
| Frontend | Blade + Tailwind CDN + Chart.js 4 + Vanilla JS (tanpa build) |

## 2. Struktur repo & pemilik file

```text
README.md                                          # tim (ringkasan + arsitektur)
responsi/inisialisasi.md, jobdesk-1/2/3.md         # semua (masing-masing isi bagiannya)
config/mqtt.php                                    # Lulu
app/Services/MqttBridgeService.php                 # Lulu
app/Console/Commands/MqttSubscribeHama.php         # Lulu
app/Http/Controllers/ControlController.php         # Lulu
routes/console.php                                 # Lulu (+2 route titipan di web.php)
database/migrations/*sensor_logs*                  # Faizal
database/migrations/*control_logs*                 # Faizal
app/Models/SensorLog.php, ControlLog.php           # Faizal
app/Http/Controllers/Api/SensorDataController.php  # Faizal
routes/api.php                                     # Faizal
bootstrap/app.php (registrasi api routes)          # Faizal
app/Http/Controllers/DashboardController.php       # Bahtiar
resources/views/layouts/app.blade.php              # Bahtiar
resources/views/dashboard.blade.php                # Bahtiar
resources/views/partials/*.blade.php (3 file)      # Bahtiar
public/js/dashboard-polling/chart/control.js       # Bahtiar
routes/web.php                                     # Bahtiar
```

Setup (Windows/Laragon):

```bash
composer install
copy .env.example .env    # isi DB + MQTT_HOST/PORT, JANGAN commit .env
composer require php-mqtt/client
php artisan key:generate
php artisan migrate
php artisan serve                    # http://127.0.0.1:8000
php artisan mqtt:subscribe-hama      # terminal 2
```

## 3. Kontrak bersama (jangan diubah sepihak)

### 3.1 Topik MQTT

| Arah | Topik | Isi |
|---|---|---|
| ESP32 -> Laravel (1 dtk) | `pertanian/hama/status` | `{"gerakan":bool,"jarak_cm":float\|null,"status":"AMAN\|WASPADA\|BAHAYA","alarm":"ACTIVE\|OFF","lonceng":"ON\|OFF","mode":"AUTO\|MANUAL"}` |
| Laravel -> ESP32 | `pertanian/hama/kontrol` | `{"mode":"AUTO\|MANUAL"}` atau `{"buzzer\|led\|lonceng":"ON\|OFF"}` |

Enum yang divalidasi worker: `status` AMAN/WASPADA/BAHAYA, `alarm` ACTIVE/OFF,
`lonceng` ON/OFF, `mode` AUTO/MANUAL; `jarak_cm` boleh `null` (gagal baca,
firmware menahan nilai terakhir 1,5 dtk). Firmware otomatis pindah `MANUAL`
jika payload kontrol berisi key aktuator (buzzer/led/lonceng).

### 3.2 Route HTTP

| Method | Endpoint | Pemilik | Keterangan |
|---|---|---|---|
| GET | `/` | Bahtiar | Dashboard Blade |
| POST | `/control/mode` | Lulu | `{mode:AUTO\|MANUAL}` |
| POST | `/control/actuator` | Lulu | `{device:buzzer\|led\|lonceng, state:ON\|OFF}` |
| GET | `/api/sensor/latest` | Faizal | 1 data terbaru (null-safe) |
| GET | `/api/sensor/history?limit=50` | Faizal | riwayat + `threshold{near_cm:50,far_cm:55}` |
| GET | `/api/control/logs?limit=20` | Faizal | audit kontrol |

Format sukses: `{sukses:true, pesan, data}`. Gagal MQTT: 502 `{sukses:false, status:failed}`.

### 3.3 Kolom tabel

`sensor_logs`: `gerakan bool, jarak_cm decimal(5,1) null, status(10), alarm(10), lonceng(10), mode(10)`.
`control_logs`: `action(20), value(20), payload json, status(sent|failed)`.

### 3.4 Threshold & parameter firmware (dipakai semua)

`NEAR_CM=50` masuk BAHAYA, `FAR_CM=55` keluar BAHAYA (histeresis 5 cm),
PIR hold 3 dtk + warmup 30 dtk, LED blink 500 ms, servo diam 90° ayun 60–120°,
buzzer 2500 Hz idle HIGH (low-level trigger), publish 1 dtk, reconnect 5 dtk,
sampling 250 ms, median 3x, jarak valid 2–400 cm, hold jarak 1,5 dtk.

## 4. Branch + urutan merge

```bash
git checkout main
git checkout -b feat/db-api-faizal      # Faizal: migration + model + 3 API
git checkout -b feat/mqtt-lulu          # Lulu: config + service + worker + kontrol
git checkout -b feat/frontend-bahtiar   # Bahtiar: dashboard + JS + dokumen
```

| Branch | Isi | Merge saat |
|---|---|---|
| `feat/db-api-faizal` | migration/model/API | duluan (fondasi) |
| `feat/mqtt-lulu` | bridge MQTT + endpoint kontrol | kedua (butuh model dari Faizal) |
| `feat/frontend-bahtiar` | UI + JS + responsi/ | terakhir (butuh API Faizal + kontrol Lulu) |

Urutan merge: **Faizal -> Lulu -> Bahtiar**, PR ke `main`, 1 approve teman.
Konflik diselesaikan di branch sendiri.

## 5. Aturan commit

Format `tipe: penjelasan`, contoh: `feat: worker subscribe status ke sensor_logs`,
`fix: worker auto-reconnect saat broker menutup socket`. Setiap anggota commit
dengan identitasnya sendiri (`git -c user.name="..." -c user.email="..." commit`)
agar `git log` menunjukkan pembagian kerja. Push tiap langkah selesai + verifikasi
endpoint terkait. Detail per anggota: `jobdesk-1.md` (Lulu), `jobdesk-2.md` (Faizal),
`jobdesk-3.md` (Bahtiar).
