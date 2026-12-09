{{-- Milik Bahtiar: tab/modal spesifikasi pin + hasil kalibrasi --}}
<div class="bg-white rounded shadow p-4">
  <h2 class="font-bold mb-2">🔧 Spesifikasi Hardware & Kalibrasi</h2>
  <div class="grid md:grid-cols-2 gap-4 text-sm">
    <div>
      <h3 class="font-bold">Mapping Pin ESP32 DevKit 30</h3>
      <table class="w-full mt-1"><thead><tr class="bg-slate-100"><th>Komponen</th><th>GPIO</th><th>Ket</th></tr></thead><tbody>
        <tr class="border-t"><td>PIR HC-SR501</td><td class="font-mono">27</td><td>Warmup 30 dtk, hold 3 dtk</td></tr>
        <tr class="border-t"><td>HC-SR04 TRIG</td><td class="font-mono">18</td><td>Median 3x, valid 2–400 cm</td></tr>
        <tr class="border-t"><td>HC-SR04 ECHO</td><td class="font-mono">19 (+R 1kΩ)</td><td>pulseIn max 30 ms</td></tr>
        <tr class="border-t"><td>LED Merah</td><td class="font-mono">26 (+R 220Ω)</td><td>ON / blink 500ms / OFF</td></tr>
        <tr class="border-t"><td>Buzzer pasif</td><td class="font-mono">14</td><td>Low-level, 2500 Hz, idle HIGH</td></tr>
        <tr class="border-t"><td>Servo SG90</td><td class="font-mono">33</td><td>Diam 90°, ayun 60°–120°</td></tr>
      </tbody></table>
    </div>
    <div>
      <h3 class="font-bold">Logika Threshold & Histeresis</h3>
      <table class="w-full mt-1"><thead><tr class="bg-slate-100"><th>Kondisi</th><th>Status</th></tr></thead><tbody>
        <tr class="border-t"><td>gerakan=false</td><td>AMAN — semua mati</td></tr>
        <tr class="border-t"><td>gerakan=true & jarak&gt;50 / null</td><td>WASPADA — LED blink</td></tr>
        <tr class="border-t"><td>gerakan=true & jarak≤50</td><td>BAHAYA — LED+buzzer+servo</td></tr>
        <tr class="border-t"><td>Keluar BAHAYA jika jarak&gt;55</td><td>Histeresis 5 cm</td></tr>
      </tbody></table>
      <h3 class="font-bold mt-3">Hasil Uji Alat (isi dari laporan)</h3>
      <ul class="list-disc ml-5"><li>PIR efektif 1–3 m, hold 3 dtk</li><li>Ultrasonik error ±1 cm setelah OFFSET_CM</li><li>MQTT publish 1 dtk ke broker.hivemq.com</li></ul>
    </div>
  </div>
</div>
