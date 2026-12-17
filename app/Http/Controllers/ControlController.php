<?php

namespace App\Http\Controllers;

use App\Models\ControlLog;
use App\Services\MqttBridgeService;
use Illuminate\Http\Request;

/**
 * Milik Anggota 1: Bahtiar Rizqi Efendy (H1H024006)
 * Menerima HTTP POST dari dashboard -> simpan control_logs -> publish ke
 * pertanian/hama/kontrol. Firmware otomatis pindah MANUAL jika perintah aktuator.
 */
class ControlController extends Controller
{
    public function __construct(protected MqttBridgeService $bridge) {}

    /** POST /control/mode {mode: AUTO|MANUAL} */
    public function mode(Request $request)
    {
        $validated = $request->validate([
            'mode' => 'required|in:AUTO,MANUAL',
        ]);

        $payload = ['mode' => $validated['mode']];
        $sent = $this->bridge->publishControl($payload);

        $log = ControlLog::create([
            'action'  => 'mode',
            'value'   => $validated['mode'],
            'payload' => $payload,
            'status'  => $sent ? 'sent' : 'failed',
        ]);

        return response()->json([
            'sukses' => $sent,
            'pesan'  => $sent ? 'Mode ' . $validated['mode'] . ' terkirim' : 'Gagal publish ke MQTT',
            'data'   => $log,
        ], $sent ? 200 : 502);
    }

    /** POST /control/actuator {device: buzzer|led|lonceng, state: ON|OFF} */
    public function actuator(Request $request)
    {
        $validated = $request->validate([
            'device' => 'required|in:buzzer,led,lonceng',
            'state'  => 'required|in:ON,OFF',
        ]);

        // Key harus persis seperti dibaca firmware: "buzzer", "led", "lonceng"
        $payload = [$validated['device'] => $validated['state']];
        $sent = $this->bridge->publishControl($payload);

        $log = ControlLog::create([
            'action'  => $validated['device'],
            'value'   => $validated['state'],
            'payload' => $payload,
            'status'  => $sent ? 'sent' : 'failed',
        ]);

        return response()->json([
            'sukses' => $sent,
            'pesan'  => $sent ? ucfirst($validated['device']) . ' ' . $validated['state'] : 'Gagal publish ke MQTT',
            'data'   => $log,
        ], $sent ? 200 : 502);
    }
}
