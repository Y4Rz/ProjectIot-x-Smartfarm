<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Smart Hama — Monitoring & Kontrol IoT</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <style>
    /* Status AMAN hijau, WASPADA kuning berkedip 500ms, BAHAYA merah berdenyut */
    @keyframes blink-waspada { 0%,100% { opacity: 1; } 50% { opacity: .35; } }
    @keyframes pulse-bahaya { 0%,100% { transform: scale(1); } 50% { transform: scale(1.03); } }
    .status-WASPADA { animation: blink-waspada 0.5s infinite; }
    .status-BAHAYA { animation: pulse-bahaya 1s infinite; }
  </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
  <nav class="bg-green-800 text-white px-4 py-3 flex justify-between items-center">
    <div class="font-bold">🌾 Smart Hama <span class="font-normal text-green-200 text-sm">UNSOED • ESP32 + Laravel + HiveMQ</span></div>
    <div class="text-sm">Mode: <span id="nav-mode" class="font-mono font-bold">-</span></div>
  </nav>
  <main class="max-w-6xl mx-auto p-4 space-y-4">
    @yield('content')
  </main>
  <footer class="text-center text-xs text-slate-500 py-6">
    Prodi Teknik Komputer UNSOED — Pemrograman Web 2 + Praktikum IoT • Broker: broker.hivemq.com:1883
  </footer>
  @stack('scripts')
</body>
</html>
