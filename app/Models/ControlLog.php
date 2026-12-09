<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Milik Anggota 2: Muhammad Faizal Khabibi (H1H024003)
 * Riwayat perintah kontrol dashboard -> MQTT.
 */
class ControlLog extends Model
{
    use HasFactory;

    protected $fillable = ['action', 'value', 'payload', 'status'];

    protected $casts = [
        'payload' => 'array',
    ];
}
