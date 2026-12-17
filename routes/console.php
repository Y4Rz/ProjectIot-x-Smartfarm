<?php

use App\Console\Commands\MqttSubscribeHama;
use Illuminate\Support\Facades\Schedule;

// Milik Bahtiar: worker MQTT jalan terus. Jalankan manual:
// php artisan mqtt:subscribe-hama
// Atau via scheduler setiap menit (tanpa overlap).
Schedule::command(MqttSubscribeHama::class)->everyMinute()->withoutOverlapping();
