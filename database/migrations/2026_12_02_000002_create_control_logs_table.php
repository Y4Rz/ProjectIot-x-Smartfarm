<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Milik Anggota 2: Muhammad Faizal Khabibi (H1H024003)
 * Audit tiap klik user di dashboard sebelum di-publish ke pertanian/hama/kontrol.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('control_logs', function (Blueprint $table) {
            $table->id();
            $table->string('action', 20);      // mode | buzzer | led | lonceng
            $table->string('value', 20);       // AUTO|MANUAL atau ON|OFF
            $table->json('payload'); // JSON persis yg dikirim, cth {"buzzer":"ON"}
            $table->string('status', 20)->default('sent'); // sent | failed
            $table->timestampsTz();
            $table->index(['created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('control_logs');
    }
};
