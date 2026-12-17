# Jobdesk 2 — Muhammad Faizal Khabibi (H1H024003): Database & REST API

**Branch:** `feat/db-api-faizal` (merge DULUAN sebagai fondasi). Baca `inisialisasi.md` dulu.
**File milikmu:** `database/migrations/2026_12_02_000001_create_sensor_logs_table.php`,
`2026_12_02_000002_create_control_logs_table.php`, `app/Models/SensorLog.php`,
`ControlLog.php`, `app/Http/Controllers/Api/SensorDataController.php`,
`routes/api.php`, registrasi api di `bootstrap/app.php`.

> Kondisi saat ini: migration sudah jalan (tabel terisi 1000+ baris telemetry asli)
> dan 3 API hijau. Target sesi ini: commit beratribut namamu di branch
> `feat/db-api-faizal` + verifikasi ulang endpoint.

## Langkah 1 — Migration sensor_logs

Kolom selaras JSON firmware: `gerakan boolean NOT NULL` (PIR GPIO 27),
`jarak_cm decimal(5,1) NULL` (null = gagal baca echo, firmware tahan nilai 1,5 dtk),
`status varchar(10)` AMAN/WASPADA/BAHAYA, `alarm varchar(10)` ACTIVE/OFF (buzzer 2500 Hz),
`lonceng varchar(10)` ON/OFF (servo 60–120° vs diam 90°), `mode varchar(10)` default AUTO,
`timestampsTz` + index `created_at, status`.
**Commit:** `feat: migration sensor_logs selaras JSON firmware`

## Langkah 2 — Migration control_logs + Models

`control_logs`: `action varchar(20)` (mode/buzzer/led/lonceng), `value varchar(20)`
(AUTO/MANUAL/ON/OFF), `payload json` (persis yang di-publish), `status` sent/failed.
`SensorLog`: fillable 6 kolom, casts `gerakan bool`, `jarak_cm float`.
`ControlLog`: casts `payload array`.
Catatan lingkungan: target produksi PostgreSQL (`jsonb`), lokal sementara SQLite
(`json`) — satu baris beda tipe, didokumentasi di migration.
**Commit:** `feat: migration control_logs + model SensorLog ControlLog`

## Langkah 3 — REST API

- `latest()`: 1 data terbaru atau `data:null` (null-safe, dashboard first-paint aman).
- `history(?limit=50, maks 200)`: `items` kronologis (reverse), `total`, `limit`,
  `threshold{near_cm:50, far_cm:55}` untuk garis ambang Chart.js.
- `controlLogs(?limit=20, maks 100)`: audit perintah user.
- `routes/api.php`: 3 GET di atas; Laravel 11 butuh registrasi eksplisit di
  `bootstrap/app.php` (`->withRouting(api: ...)`).
**Commit:** `feat: REST sensor latest/history + control logs`

## Verifikasi

```bash
php artisan migrate
php artisan tinker --execute="echo 'sensor:'.App\Models\SensorLog::count().' control:'.App\Models\ControlLog::count();"
Invoke-WebRequest http://127.0.0.1:8000/api/sensor/latest
Invoke-WebRequest "http://127.0.0.1:8000/api/sensor/history?limit=5"
Invoke-WebRequest "http://127.0.0.1:8000/api/control/logs?limit=5"
# history wajib memuat: items kronologis, total, threshold near_cm:50 far_cm:55
```

## Checklist

- [ ] Branch `feat/db-api-faizal` berisi 3 commit beratribut Faizal
- [ ] `latest` null-safe, `history` ada `threshold 50/55`, limit dibatasi 1–200
- [ ] `control_logs` terisi tiap klik tombol dashboard
- [ ] Merge duluan via PR, 1 approve
