<?php

namespace App\Http\Controllers;

use App\Models\ControlLog;
use App\Models\SensorLog;

/**
 * Milik Anggota 3: Lulu Waskito Adi (H1H024001)
 * Menyajikan halaman dashboard + data awal agar first-paint tidak kosong
 * sebelum polling JS berjalan.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $latest = SensorLog::latest('id')->first();
        $history = SensorLog::latest('id')->limit(30)->get()->reverse()->values();
        $controls = ControlLog::latest('id')->limit(10)->get();

        return view('dashboard', compact('latest', 'history', 'controls'));
    }
}
