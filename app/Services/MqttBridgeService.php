<?php

namespace App\Services;

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

/**
 * Milik Anggota 1: Bahtiar Rizqi Efendy (H1H024006)
 * Bridge MQTT <-> HTTP untuk Smart Hama.
 * - Subscribe: pertanian/hama/status (ESP32 -> Laravel, 1 detik)
 * - Publish  : pertanian/hama/kontrol (Laravel -> ESP32)
 */
class MqttBridgeService
{
    public string $host;
    public int $port;
    public string $topicStatus = 'pertanian/hama/status';
    public string $topicKontrol = 'pertanian/hama/kontrol';

    public function __construct()
    {
        $this->host = config('mqtt.host', 'broker.hivemq.com');
        $this->port = (int) config('mqtt.port', 1883);
    }

    protected function makeClient(): MqttClient
    {
        $clientId = 'SmartHama-laravel-' . substr(md5((string) microtime(true)), 0, 8);
        return new MqttClient($this->host, $this->port, $clientId);
    }

    protected function connectionSettings(): ConnectionSettings
    {
        return (new ConnectionSettings)
            ->setUseTls(false)
            ->setKeepAliveInterval(60)
            ->setConnectTimeout(5);
    }

    /**
     * Publish perintah kontrol ke ESP32.
     * $payload contoh: ['mode' => 'MANUAL'] atau ['buzzer' => 'ON']
     * Firmware (mqttCallback) hanya membaca string "ON"/"OFF"/"AUTO"/"MANUAL"
     * dan otomatis masuk MANUAL jika ada key buzzer/led/lonceng.
     */
    public function publishControl(array $payload): bool
    {
        $client = $this->makeClient();
        try {
            $client->connect($this->connectionSettings(), true);
            $client->publish($this->topicKontrol, json_encode($payload), 0);
            $client->disconnect();
            return true;
        } catch (\Throwable $e) {
            report($e);
            return false;
        }
    }

    /**
     * Subscribe blocking ke topik status. Callback menerima array hasil json_decode.
     * Dipakai oleh Command mqtt:subscribe-hama.
     */
    public function subscribeStatus(callable $onMessage): void
    {
        $client = $this->makeClient();
        $client->connect($this->connectionSettings(), true);
        $client->subscribe($this->topicStatus, function (string $topic, string $message) use ($onMessage) {
            $data = json_decode($message, true);
            if (is_array($data)) {
                $onMessage($data);
            }
        }, 0);
        // loop(true) = blocking sampai proses dimatikan (dijalankan sebagai worker)
        $client->loop(true);
    }

    /**
     * Validasi payload status dari ESP32 sebelum disimpan.
     * Format firmware: {"gerakan":bool,"jarak_cm":float|null,"status":enum,
     *   "alarm":"ACTIVE"|"OFF","lonceng":"ON"|"OFF","mode":"AUTO"|"MANUAL"}
     */
    public static function validateStatusPayload(array $data): bool
    {
        if (!array_key_exists('gerakan', $data)) return false;
        if (!in_array($data['status'] ?? null, ['AMAN', 'WASPADA', 'BAHAYA'], true)) return false;
        if (!in_array($data['alarm'] ?? null, ['ACTIVE', 'OFF'], true)) return false;
        if (!in_array($data['lonceng'] ?? null, ['ON', 'OFF'], true)) return false;
        if (!in_array($data['mode'] ?? null, ['AUTO', 'MANUAL'], true)) return false;
        // jarak_cm boleh null (gagal baca) atau angka 2-400 (di luar itu dianggap null oleh firmware)
        if (array_key_exists('jarak_cm', $data) && !is_null($data['jarak_cm']) && !is_numeric($data['jarak_cm'])) return false;
        return true;
    }
}
