<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Milik Anggota 2: Muhammad Faizal Khabibi (H1H024003)
 * 1 baris = 1 payload JSON pertanian/hama/status dari ESP32 (tiap 1 detik).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensor_logs', function (Blueprint $table) {
            $table->id();
            $table->boolean('gerakan');                       // map gerakan: true/false (PIR GPIO 27)
            $table->decimal('jarak_cm', 5, 1)->nullable();     // map jarak_cm: 49.8 / null (HC-SR04, valid 2-400)
            $table->string('status', 10);                     // AMAN | WASPADA | BAHAYA
            $table->string('alarm', 10);                      // ACTIVE (buzzer 2500Hz bunyi) | OFF
            $table->string('lonceng', 10);                    // ON (servo ayun 60-120) | OFF (diam 90)
            $table->string('mode', 10)->default('AUTO');       // AUTO | MANUAL
            $table->timestampsTz();                           // created_at untuk grafik & riwayat
            $table->index(['created_at']);
            $table->index(['status']);
            $table->index(['created_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensor_logs');
    }
};
