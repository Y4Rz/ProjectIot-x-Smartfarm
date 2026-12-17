<?php
// Milik Bahtiar: konfigurasi broker publik HiveMQ
return [
    'host' => env('MQTT_HOST', 'broker.hivemq.com'),
    'port' => env('MQTT_PORT', 1883),
];
