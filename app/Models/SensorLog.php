<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Milik Anggota 2: Muhammad Faizal Khabibi (H1H024003)
 * Telemetri ESP32. Cast menjaga tipe: gerakan bool, jarak_cm float|null.
 */
class SensorLog extends Model
{
    use HasFactory;

    protected $fillable = ['gerakan', 'jarak_cm', 'status', 'alarm', 'lonceng', 'mode'];

    protected $casts = [
        'gerakan'  => 'boolean',
        'jarak_cm' => 'float',
    ];
}
