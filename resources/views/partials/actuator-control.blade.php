{{-- Milik Bahtiar: toggle AUTO/MANUAL + saklar buzzer/LED/lonceng --}}
<div class="bg-white rounded shadow p-4">
  <h2 class="font-bold mb-2">🎛️ Panel Kontrol (publish ke pertanian/hama/kontrol)</h2>
  <div class="flex gap-2 mb-3">
    <button data-mode="AUTO" class="btn-mode bg-slate-200 px-4 py-2 rounded font-bold">AUTO</button>
    <button data-mode="MANUAL" class="btn-mode bg-slate-200 px-4 py-2 rounded font-bold">MANUAL</button>
  </div>
  <p class="text-xs text-slate-500 mb-3">Perintah aktuator otomatis memindahkan ESP32 ke MANUAL (lihat firmware mqttCallback).</p>
  <div class="grid grid-cols-3 gap-2">
    <button data-device="buzzer" data-state="ON" class="btn-act bg-red-100 px-2 py-2 rounded">🔊 Buzzer ON</button>
    <button data-device="buzzer" data-state="OFF" class="btn-act bg-slate-100 px-2 py-2 rounded">🔇 Buzzer OFF</button>
    <button data-device="led" data-state="ON" class="btn-act bg-yellow-100 px-2 py-2 rounded">💡 LED ON</button>
    <button data-device="led" data-state="OFF" class="btn-act bg-slate-100 px-2 py-2 rounded">LED OFF</button>
    <button data-device="lonceng" data-state="ON" class="btn-act bg-green-100 px-2 py-2 rounded">🔔 Lonceng ON</button>
    <button data-device="lonceng" data-state="OFF" class="btn-act bg-slate-100 px-2 py-2 rounded">Lonceng OFF</button>
  </div>
  <div id="control-msg" class="text-sm mt-2 text-slate-600"></div>
</div>
