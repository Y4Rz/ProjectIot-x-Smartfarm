# jobdesk-2 — Muhammad Faizal Khabibi (H1H024003): Database & REST API

**Fitur milikmu: 2 tabel (sensor_logs, control_logs) + 3 REST API polling**

**Branch:** `jobdesk-2` (mulai: `git checkout main && git pull && git checkout jobdesk-2`;
merge via PR setelah checklist hijau — kamu merge DULUAN, fondasi untuk jobdesk-1).
Baca `inisialisasi.md` dulu, terutama kontrak bagian 3.

**File milikmu (jangan sentuh file lain):**
`database/migrations/2026_12_02_000001_create_sensor_logs_table.php`,
`database/migrations/2026_12_02_000002_create_control_logs_table.php`,
`app/Models/SensorLog.php`, `app/Models/ControlLog.php`,
`app/Http/Controllers/Api/SensorDataController.php`, `routes/api.php`,
registrasi api di `bootstrap/app.php`.

## Langkah 1 — Migration sensor_logs

Kolom selaras JSON firmware:

- `gerakan boolean NOT NULL` (PIR)
- `jarak_cm decimal(5,1) NULL` — null = gagal baca echo; firmware menahan nilai
  terakhir 1,5 dtk (DIST_HOLD_MS). Jangan NOT NULL.
- `status varchar(10)` AMAN/WASPADA/BAHAYA
- `alarm varchar(10)` ACTIVE/OFF (buzzer 2500 Hz)
- `lonceng varchar(10)` ON/OFF (servo 60–120° vs diam 90°)
- `mode varchar(10)` default AUTO
- `timestampsTz()` + index `created_at, status` (query grafik & filter status)

Catatan DB: target produksi PostgreSQL `jsonb`; lokal SQLite `json`.
Beda satu baris ini saja, sisanya identik.

**Commit:** `feat: migration sensor_logs selaras JSON firmware` → push boleh.

## Langkah 2 — Migration control_logs + Models

`control_logs`: `action varchar(20)` (mode/buzzer/led/lonceng), `value varchar(20)`
(AUTO/MANUAL/ON/OFF), `payload json` (persis yang di-publish, contoh `{"buzzer":"ON"}`),
`status` default sent (sent|failed), `timestampsTz`, index created_at.

`SensorLog`: `$fillable` 6 kolom, casts `gerakan => boolean`, `jarak_cm => float`.
`ControlLog`: casts `payload => array`.

**Commit:** `feat: migration control_logs + model SensorLog ControlLog` → push boleh.

## Langkah 3 — REST API

`app/Http/Controllers/Api/SensorDataController.php`:

- `latest()`: `SensorLog::latest('id')->first()`; kosong -> `{sukses:true, data:null}`
  (null-safe, jangan 500 saat DB masih kosong).
- `history(?limit=50)`: clamp 1–200; ambil `latest('id')->limit()->get()->reverse()->values()`
  (kronologis untuk Chart.js); respons `data{items, total, limit,
  threshold{near_cm:50, far_cm:55}}` — threshold ini yang dipakai garis ambang grafik.
- `controlLogs(?limit=20)`: clamp 1–100, terbaru dulu.

`routes/api.php`: 3 GET di atas. Laravel 11 butuh registrasi eksplisit:
`bootstrap/app.php` `->withRouting(api: __DIR__.'/../routes/api.php', ...)`.

**Commit:** `feat: REST sensor latest/history + control logs` → push boleh.

## Verifikasi (cek wajib sebelum merge)

```bash
php artisan migrate                      # sukses di laptop-mu
php -l app/Http/Controllers/Api/SensorDataController.php
php -l database/migrations/2026_12_02_000001_create_sensor_logs_table.php
php -l database/migrations/2026_12_02_000002_create_control_logs_table.php

php artisan serve                        # terminal 1

Invoke-WebRequest http://127.0.0.1:8000/api/sensor/latest
# data:null kalau DB kosong (bukan error)

Invoke-WebRequest "http://127.0.0.1:8000/api/sensor/history?limit=5"
# wajib ada: items kronologis, total, threshold near_cm:50 far_cm:55

Invoke-WebRequest "http://127.0.0.1:8000/api/control/logs?limit=5"
```

Tes tahan konflik laptop lain: setelah jobdesk-1 merge dan worker berjalan,
`total` di history bertambah tiap detik — ini bukti write Bahtiar (worker) dan read API-mu
jalan di DB yang sama tanpa tabrakan.

## Checklist serah terima

- [ ] `php artisan migrate` sukses di laptop-mu (SQLite lokal, siap pgsql)
- [ ] `latest` null-safe; `history` ada `threshold 50/55`; limit di-clamp
- [ ] `control_logs` terisi tiap klik tombol dashboard
- [ ] Semua `php -l` hijau untuk 6 file milikmu
- [ ] Commit di branch `jobdesk-2` dari akun GitHub-mu sendiri
- [ ] Merge ke `main` via PR DULUAN (fondasi), 1 approve teman
