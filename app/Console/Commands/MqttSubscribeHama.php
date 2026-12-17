<?php

namespace App\Console\Commands;

use App\Models\SensorLog;
use App\Services\MqttBridgeService;
use Illuminate\Console\Command;

/**
 * Milik Anggota 1: Bahtiar Rizqi Efendy (H1H024006)
 * Worker bridge: php artisan mqtt:subscribe-hama
 * Subscribe pertanian/hama/status -> simpan ke sensor_logs (PostgreSQL).
 */
class MqttSubscribeHama extends Command
{
    protected $signature = 'mqtt:subscribe-hama';
    protected $description = 'Subscribe topik pertanian/hama/status dari ESP32 ke tabel sensor_logs';

    public function handle(MqttBridgeService $bridge): int
    {
        $this->info('Menghubungkan ke broker.hivemq.com:1883 ...');
        $this->info('Subscribe: pertanian/hama/status (Ctrl+C untuk berhenti)');

        // Auto-reconnect: broker publik kadang menutup socket (EOF).
        // Loop di sini agar worker tidak mati, cukup tunggu 5 dtk lalu sambung lagi.
        while (true) {
            try {
                $bridge->subscribeStatus(function (array $data) {
                if (!MqttBridgeService::validateStatusPayload($data)) {
                    $this->warn('Payload tidak valid, dilewati: ' . json_encode($data));
                    return;
                }

                SensorLog::create([
                    'gerakan'  => (bool) $data['gerakan'],
                    // firmware kirim null jika tidak terbaca; -1 tidak pernah dikirim (sudah jadi null)
                    'jarak_cm' => is_null($data['jarak_cm'] ?? null) ? null : (float) $data['jarak_cm'],
                    'status'   => $data['status'],
                    'alarm'    => $data['alarm'],   // ACTIVE = buzzer bunyi 2500Hz
                    'lonceng'  => $data['lonceng'], // ON = servo ayun 60-120 derajat
                    'mode'     => $data['mode'],
                ]);

                $this->line(sprintf(
                    '[%s] %s | gerak=%s jarak=%s alarm=%s lonceng=%s mode=%s',
                    now()->format('H:i:s'),
                    $data['status'],
                    $data['gerakan'] ? 'ya' : 'tidak',
                    $data['jarak_cm'] ?? 'null',
                    $data['alarm'],
                    $data['lonceng'],
                    $data['mode']
                ));
            });
        } catch (\Throwable $e) {
            $this->error('MQTT error: ' . $e->getMessage() . ' — reconnect 5 dtk...');
            sleep(5);
        }
        }
    }
}
