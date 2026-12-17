# jobdesk-1 — Bahtiar Rizqi Efendy (H1H024006): Bridge MQTT & Kontrol Aktuator

**CRUD/fitur milikmu: telemetry MQTT (ESP32 -> DB) + perintah kontrol (dashboard -> ESP32)**

**Branch:** `jobdesk-1` (mulai: `git checkout main && git pull && git checkout jobdesk-1`;
merge via PR setelah checklist hijau).
Baca `inisialisasi.md` dulu, terutama kontrak bagian 3.

**File milikmu (jangan sentuh file lain):**
`config/mqtt.php`, `app/Services/MqttBridgeService.php`,
`app/Console/Commands/MqttSubscribeHama.php`,
`app/Http/Controllers/ControlController.php`, `routes/console.php`
(+ isi 2 route POST di `routes/web.php`, digabung Lulu di setup awal).

## Langkah 1 — Config + Service bridge

**Path:** `config/mqtt.php` — baca `MQTT_HOST`/`MQTT_PORT` dari env,
default `broker.hivemq.com:1883`.

**Path:** `app/Services/MqttBridgeService.php` — 4 bagian:

- `makeClient()`: clientId unik `SmartHama-laravel-<hash8>` — clientId sama akan
  saling menendang antar koneksi broker.
- `publishControl(array $payload): bool`: connect -> publish `pertanian/hama/kontrol`
  -> disconnect. Return `false` saat gagal (controller yang memutus HTTP status).
- `subscribeStatus(callable $onMessage)`: subscribe `pertanian/hama/status`,
  json_decode, panggil callback hanya jika hasil array.
- `validateStatusPayload(array): bool`: enum `status` AMAN/WASPADA/BAHAYA,
  `alarm` ACTIVE/OFF, `lonceng` ON/OFF, `mode` AUTO/MANUAL;
  `jarak_cm` boleh null atau numeric.

**Commit:** `chore: config MQTT HiveMQ + MqttBridgeService` → push boleh.

## Langkah 2 — Worker subscriber dengan auto-reconnect

**Path:** `app/Console/Commands/MqttSubscribeHama.php` (`php artisan mqtt:subscribe-hama`).

- Loop tak berujung: broker publik kadang menutup socket (`socket has reached EOF`).
  Tangkap error, tunggu 5 dtk, connect ulang — worker tidak boleh mati sendiri.
- Tiap pesan valid: `SensorLog::create` (`gerakan` bool, `jarak_cm` float|null,
  `status`, `alarm`, `lonceng`, `mode`) + cetak
  `[HH:MM:SS] STATUS | gerak jarak alarm lonceng mode`.
- Payload invalid: `$this->warn(...)` dan lanjut — jangan crash worker.

**Path:** `routes/console.php` — schedule everyMinute tanpa overlap (alternatif;
utamanya dijalankan manual di terminal 2).

**Commit:** `feat: worker subscribe status ke sensor_logs` → push boleh.
**Commit:** `fix: worker auto-reconnect saat broker menutup socket` → push boleh.

## Langkah 3 — Endpoint kontrol

**Path:** `app/Http/Controllers/ControlController.php`

- `mode(Request)`: validasi `mode in:AUTO,MANUAL` -> publish `{"mode":...}` ->
  `ControlLog::create(action=mode, value, payload, status sent|failed)` ->
  200 `{sukses:true}` atau 502 `{sukses:false}`.
- `actuator(Request)`: validasi `device in:buzzer,led,lonceng`, `state in:ON,OFF` ->
  payload key PERSIS firmware `{"buzzer":"ON"}` (firmware auto pindah MANUAL) ->
  simpan log -> publish.

**Commit:** `feat: POST kontrol mode + aktuator ke HiveMQ` → push boleh.

## Verifikasi (cek wajib sebelum merge)

```bash
php -l app/Console/Commands/MqttSubscribeHama.php
php -l app/Services/MqttBridgeService.php
php -l app/Http/Controllers/ControlController.php

php artisan mqtt:subscribe-hama     # terminal 2; nyalakan ESP32 -> baris masuk tiap 1 dtk
# PENTING: matikan dulu worker lama sebelum jalan baru — worker dobel = data 2x

# dari laptop lain yang satu jaringan:
# http://<ip-laptop-bahtiar>:8000 tidak perlu; cukup cek lewat MQTT Explorer:
#   subscribe pertanian/hama/status -> payload masuk tiap 1 dtk
#   klik tombol kontrol di dashboard (laptop siapa pun) -> payload kontrol muncul
```

Cek audit kontrol dari laptop mana pun setelah jobdesk-2 merge:

```bash
Invoke-WebRequest "http://127.0.0.1:8000/api/control/logs?limit=5"
# harus muncul baris action=mode/buzzer/led/lonceng + status=sent
```

## Checklist serah terima

- [ ] Semua `php -l` hijau untuk 5 file milikmu
- [ ] `php artisan mqtt:subscribe-hama` menerima JSON tiap 1 dtk tanpa mati
      (tes putus: matikan internet 10 dtk, worker harus reconnect sendiri)
- [ ] Payload invalid di-warn, worker tetap hidup
- [ ] POST `/control/mode` + `/control/actuator` tercatat `control_logs`
      + payload terlihat di MQTT Explorer / Serial ESP32 `[MQTT IN]`
- [ ] Commit di branch `jobdesk-1` dari akun GitHub-mu sendiri
- [ ] Merge ke `main` via PR setelah `jobdesk-2`, 1 approve teman
