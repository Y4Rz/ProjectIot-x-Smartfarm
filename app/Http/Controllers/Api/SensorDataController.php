<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ControlLog;
use App\Models\SensorLog;
use Illuminate\Http\Request;

/**
 * Milik Anggota 2: Muhammad Faizal Khabibi (H1H024003)
 * REST JSON untuk polling dashboard (Vanilla JS milik Bahtiar).
 * - GET /api/sensor/latest  -> 1 data terbaru (kartu status)
 * - GET /api/sensor/history?limit=50 -> riwayat untuk Chart.js
 * - GET /api/control/logs?limit=20   -> riwayat perintah user
 */
class SensorDataController extends Controller
{
    public function latest()
    {
        $log = SensorLog::latest('id')->first();

        if (!$log) {
            return response()->json([
                'sukses' => true,
                'pesan'  => 'Belum ada data sensor',
                'data'   => null,
            ]);
        }

        return response()->json([
            'sukses' => true,
            'pesan'  => 'Data sensor terbaru',
            'data'   => $log,
        ]);
    }

    public function history(Request $request)
    {
        $limit = (int) $request->query('limit', 50);
        $limit = max(1, min($limit, 200)); // batasi 1-200 agar grafik ringan

        $items = SensorLog::latest('id')->limit($limit)->get()->reverse()->values();

        return response()->json([
            'sukses' => true,
            'pesan'  => 'Riwayat deteksi hama',
            'data'   => [
                'items' => $items,
                'total' => SensorLog::count(),
                'limit' => $limit,
                // Konstanta ambang dari firmware agar frontend konsisten:
                // NEAR_CM=50 masuk BAHAYA, FAR_CM=55 keluar BAHAYA (histeresis 5cm)
                'threshold' => ['near_cm' => 50, 'far_cm' => 55],
            ],
        ]);
    }

    public function controlLogs(Request $request)
    {
        $limit = (int) $request->query('limit', 20);
        $limit = max(1, min($limit, 100));

        $items = ControlLog::latest('id')->limit($limit)->get();

        return response()->json([
            'sukses' => true,
            'pesan'  => 'Riwayat kontrol',
            'data'   => ['items' => $items, 'limit' => $limit],
        ]);
    }
}
