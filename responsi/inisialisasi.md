# 00 — Inisialisasi Proyek & Aturan Kelompok

Dokumen ini dibaca semua anggota sebelum mulai. Tujuannya satu: environment sama,
repo sama, alur git sama, dan tiap jobdesk bisa kerja paralel tanpa menunggu yang lain.

Repo: `https://github.com/Y4Rz/ProjectIot-x-Smartfarm`. Branch utama: `main`.
Aplikasi: **Smart Hama** — monitoring & pengusir hama (Laravel 11 + PostgreSQL +
HiveMQ + ESP32). Dashboard Blade + Tailwind CDN + Chart.js, tanpa build.

## 1. Dependency (wajib sama, cek dengan perintah di kolom kanan)

| Tools | Versi minimal | Cek |
|---|---|---|
| PHP | >= 8.2 | `php -v` |
| Composer | >= 2 | `composer --version` |
| Git | wajib | `git --version` |
| PostgreSQL | >= 14, DB `smart_hama` | `psql --version` |
| Ekstensi PHP | pdo_pgsql, pgsql, mbstring | `php -m` |

Library MQTT: `php-mqtt/client` (dipasang via composer, sudah ada di `composer.json`).
Broker: `broker.hivemq.com:1883` (tanpa TLS).
> Selama PostgreSQL belum terpasang, boleh lokal pakai SQLite
> (`DB_CONNECTION=sqlite`) — skema migration sudah kompatibel keduanya.

## 2. Clone + setup di laptop masing-masing (sekali di awal)

```bash
git clone https://github.com/Y4Rz/ProjectIot-x-Smartfarm.git
cd ProjectIot-x-Smartfarm

# install dependency PHP
composer install

# env sendiri per laptop (jangan pernah commit .env)
copy .env.example .env
php artisan key:generate

# database per laptop (jangan pernah commit file DB)
php artisan migrate
```

Isi `.env` masing-masing laptop:

```text
MQTT_HOST=broker.hivemq.com
MQTT_PORT=1883
DB_CONNECTION=sqlite          # sementara; ganti pgsql saat Postgres siap
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=smart_hama
# DB_USERNAME=postgres
# DB_PASSWORD=...
```

Jalankan (2 terminal):

```bash
php artisan serve                  # terminal 1 -> http://127.0.0.1:8000
php artisan mqtt:subscribe-hama    # terminal 2 -> worker telemetry
```

Aturan penting: hanya boleh ada SATU server dan SATU worker per laptop.
Worker dobel = setiap telemetry tercatat 2x di DB.

## 3. Kontrak bersama (dibaca semua anggota, jangan ubah sepihak)

### 3.1 Topik MQTT

| Arah | Topik | Isi |
|---|---|---|
| ESP32 -> Laravel (1 dtk) | `pertanian/hama/status` | `{"gerakan":bool,"jarak_cm":float\|null,"status":"AMAN\|WASPADA\|BAHAYA","alarm":"ACTIVE\|OFF","lonceng":"ON\|OFF","mode":"AUTO\|MANUAL"}` |
| Laravel -> ESP32 | `pertanian/hama/kontrol` | `{"mode":"AUTO\|MANUAL"}` atau `{"buzzer\|led\|lonceng":"ON\|OFF"}` |

- `jarak_cm` boleh `null` = gagal baca echo (firmware menahan nilai terakhir 1,5 dtk).
- Firmware otomatis pindah `MANUAL` jika payload kontrol berisi key aktuator.

### 3.2 Route HTTP

| Method | Endpoint | Pemilik | Keterangan |
|---|---|---|---|
| GET | `/` | Jobdesk-3 | Dashboard Blade |
| POST | `/control/mode` | Jobdesk-1 | `{mode:AUTO\|MANUAL}` |
| POST | `/control/actuator` | Jobdesk-1 | `{device:buzzer\|led\|lonceng, state:ON\|OFF}` |
| GET | `/api/sensor/latest` | Jobdesk-2 | 1 data terbaru, null-safe |
| GET | `/api/sensor/history?limit=50` | Jobdesk-2 | items kronologis + `threshold{near_cm:50,far_cm:55}` |
| GET | `/api/control/logs?limit=20` | Jobdesk-2 | audit perintah |

Format respons konsisten: `{sukses:true, pesan, data}`; gagal MQTT 502 `{sukses:false, status:failed}`;
validasi gagal 422.

### 3.3 Kolom tabel

`sensor_logs`: `gerakan bool NOT NULL`, `jarak_cm decimal(5,1) NULL`,
`status(10)` AMAN/WASPADA/BAHAYA, `alarm(10)` ACTIVE/OFF, `lonceng(10)` ON/OFF,
`mode(10)` default AUTO, `timestampsTz`, index `created_at, status`.

`control_logs`: `action(20)` mode/buzzer/led/lonceng, `value(20)` AUTO/MANUAL/ON/OFF,
`payload json` (persis yang di-publish), `status` sent/failed.

### 3.4 Threshold & parameter firmware (dipakai semua)

`NEAR_CM=50` masuk BAHAYA, `FAR_CM=55` keluar (histeresis 5 cm), PIR warmup 30 dtk +
hold 3 dtk, LED blink 500 ms, servo diam 90° ayun 60–120°, buzzer 2500 Hz idle HIGH
(low-level), publish 1 dtk, reconnect 5 dtk, sampling 250 ms, median 3x, jarak valid
2–400 cm, hold jarak 1,5 dtk.

### 3.5 Peta file & pemilik (titik gabung, satu pemilik per file)

| File | Pemilik | Diubah jobdesk lain? |
|---|---|---|
| `config/mqtt.php`, `app/Services/MqttBridgeService.php` | Jobdesk-1 | tidak |
| `app/Console/Commands/MqttSubscribeHama.php` | Jobdesk-1 | tidak |
| `app/Http/Controllers/ControlController.php` | Jobdesk-1 | tidak |
| `routes/console.php` | Jobdesk-1 | tidak |
| 2 route POST di `routes/web.php` | Jobdesk-1 (isi) | Jobdesk-3 menggabungkan saat setup awal |
| 2 migration `*sensor_logs*`, `*control_logs*` | Jobdesk-2 | tidak |
| `app/Models/SensorLog.php`, `ControlLog.php` | Jobdesk-2 | tidak |
| `app/Http/Controllers/Api/SensorDataController.php` | Jobdesk-2 | tidak |
| `routes/api.php`, registrasi api `bootstrap/app.php` | Jobdesk-2 | tidak |
| `app/Http/Controllers/DashboardController.php` | Jobdesk-3 | tidak |
| `resources/views/**` (layout, dashboard, 3 partial) | Jobdesk-3 | tidak |
| `public/js/dashboard-*.js` (3 file) | Jobdesk-3 | tidak |
| `routes/web.php` | Jobdesk-3 | — |
| `README.md`, `responsi/*.md` | Jobdesk-3 | lainnya boleh usul via PR |

Karena tiap file satu pemilik, konflik merge hampir tidak mungkin terjadi.

## 4. Branch per jobdesk + aturan merge ke main

Jangan coding di `main`. Masing-masing buat branch sendiri dari `main` terbaru:

```bash
git checkout main && git pull
git checkout -b jobdesk-1   # Jobdesk 1: bridge MQTT + kontrol (Bahtiar)
git checkout -b jobdesk-2   # Jobdesk 2: database + REST API (Faizal)
git checkout -b jobdesk-3   # Jobdesk 3: frontend + dokumentasi (Lulu)
```

> Saat ini ketiga branch `jobdesk-1/2/3` sudah ada di remote berisi kode awal;
> tiap anggota cukup `git checkout jobdesk-N` (tanpa `-b`) untuk mulai bekerja.

Push branch + buka Pull Request ke `main`, minta 1 approve teman, lalu merge.
Selesaikan konflik di branch sendiri, jangan di `main`.

| Branch | Merge saat |
|---|---|
| `jobdesk-2` | duluan (fondasi): migration jalan + 3 API hijau |
| `jobdesk-1` | setelah jobdesk-2: worker terima data + POST kontrol terkirim |
| `jobdesk-3` | terakhir: dashboard polling + chart + kontrol hijau |

Bila `main` maju saat kamu bekerja:

```bash
git stash                      # simpan kerjaan belum commit (opsional)
git checkout main && git pull
git checkout jobdesk-N
git merge main                 # atau: git stash pop
```

## 5. Aturan commit & push

Format: `tipe: penjelasan singkat` — `feat`, `fix`, `chore`, `docs`.

**Identitas commit = akun GitHub masing-masing** (wajib, bukti kerja tiap orang):

```bash
git config user.name  "Nama Sesuai GitHub"
git config user.email "email-akun-github@..."   # email yang terdaftar di akun GitHub masing-masing
```

**Kapan push:** setiap 1 langkah besar selesai + cek wajib hijau:

```bash
php -l <file-yang-diubah>              # cek sintaks file PHP yang diedit
# + verifikasi endpoint yang berhubungan (curl/Invoke-WebRequest)
# + frontend: refresh halaman, pastikan tampilan & polling jalan
```

Jangan menumpuk 10 file tanpa commit. Merge ke `main` via PR, 1 approve teman.

## 6. Pembagian kerja (detail di file masing-masing)

| File | Anggota | Fokus |
|---|---|---|
| `jobdesk-1.md` | Bahtiar Rizqi Efendy (H1H024006) | Bridge MQTT (subscribe status, publish kontrol), worker, endpoint kontrol |
| `jobdesk-2.md` | Muhammad Faizal Khabibi (H1H024003) | Migration, model, REST API (latest/history/control-logs) |
| `jobdesk-3.md` | Lulu Waskito Adi (H1H024001) | Dashboard Blade, polling/chart/kontrol JS, tabel, README + responsi |

Urutan kerja: **jobdesk-2 dulu** (fondasi DB+API), jobdesk-1 menyusul, jobdesk-3
terakhir menggabungkan tampilan. Pengecualian: jika mulai dari nol di laptop baru,
ikuti urutan setup di bagian 2 — semua bisa jalan karena kode awal sudah ada di
`main` dan ketiga branch.
