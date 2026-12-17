# Jobdesk 1 — Lulu Waskito Adi (H1H024001): Backend MQTT Bridge & Kontrol Aktuator

**Branch:** `feat/mqtt-lulu`. Baca `inisialisasi.md` dulu.
**File milikmu (jangan sentuh file Faizal/Bahtiar):**
`config/mqtt.php`, `app/Services/MqttBridgeService.php`,
`app/Console/Commands/MqttSubscribeHama.php`,
`app/Http/Controllers/ControlController.php`, `routes/console.php`
(+ 2 route POST di `routes/web.php` yang digabung Bahtiar saat integrasi).

> Kondisi saat ini: kode bridge sudah jalan (telemetry ESP32 -> DB sudah terbukti
> 1000+ baris, kontrol Laravel -> ESP32 sudah terbukti lewat MQTT Explorer).
> Tugas di sesi ini: potong perubahanmu ke commit beratribut namamu di branch
> `feat/mqtt-lulu`, lalu verifikasi ulang.

## Langkah 1 — Config + Service bridge

`config/mqtt.php`: baca `MQTT_HOST`/`MQTT_PORT` dari env, default `broker.hivemq.com:1883`.
`MqttBridgeService`:
- `makeClient()` — clientId unik `SmartHama-laravel-<hash>` agar tidak ditendang broker.
- `publishControl(array)` — connect -> publish `pertanian/hama/kontrol` -> disconnect, return bool.
- `subscribeStatus(callable)` — subscribe `pertanian/hama/status`, `loop(true)` blocking.
- `validateStatusPayload()` — cek enum `status/alarm/lonceng/mode` + `jarak_cm` numeric|null.
**Commit:** `chore: config MQTT HiveMQ + MqttBridgeService`

## Langkah 2 — Worker subscriber (sudah termasuk fix reconnect)

`MqttSubscribeHama` (`mqtt:subscribe-hama`): loop tak berujung — jika broker menutup
socket (EOF, sering di broker publik), tunggu 5 dtk lalu connect ulang; worker tidak boleh mati.
Tiap pesan valid: `SensorLog::create(gerakan, jarak_cm float|null, status, alarm, lonceng, mode)`
+ cetak `[HH:MM:SS] STATUS | gerak jarak alarm lonceng mode`. Payload invalid di-warn, tidak crash.
`routes/console.php`: schedule everyMinute tanpa overlap (alternatif scheduler; utamanya jalan manual).
**Commit:** `feat: worker subscribe status ke sensor_logs`
**Commit:** `fix: worker auto-reconnect saat broker menutup socket`

## Langkah 3 — Endpoint kontrol

`ControlController@mode`: validasi `mode AUTO|MANUAL`, publish `{"mode":...}`,
`ControlLog::create(action=mode, value, payload, status sent|failed)`.
`ControlController@actuator`: validasi `device buzzer|led|lonceng, state ON|OFF`,
payload key persis firmware (`{"buzzer":"ON"}` — firmware auto pindah MANUAL).
Sukses 200 `{sukses:true, pesan, data}`, gagal MQTT 502 `{sukses:false}`.
**Commit:** `feat: POST kontrol mode + aktuator ke HiveMQ`

## Verifikasi

```bash
php artisan mqtt:subscribe-hama   # nyalakan ESP32, baris masuk tiap 1 dtk
# bunuh worker lama dulu sebelum nyalakan baru — worker dobel = data tercatat 2x
curl.exe -X POST http://127.0.0.1:8000/control/mode -H "Content-Type: application/json" -d "{\"mode\":\"MANUAL\"}"
# MQTT Explorer subscribe pertanian/hama/kontrol harus muncul {"mode":"MANUAL"}
# Serial ESP32: [MQTT IN] mode -> MANUAL
php artisan tinker --execute="echo App\Models\ControlLog::count();"
```

## Checklist

- [ ] Branch `feat/mqtt-lulu` berisi 3+ commit beratribut Lulu
- [ ] `mqtt:subscribe-hama` menerima JSON tiap 1 dtk; reconnect otomatis saat EOF
- [ ] Payload invalid di-warn, worker tetap hidup
- [ ] POST mode + actuator tercatat `control_logs` + muncul di Serial ESP32 / MQTT Explorer
- [ ] Merge ke main via PR setelah Faizal, 1 approve
