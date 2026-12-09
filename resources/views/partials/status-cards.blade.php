{{-- Milik Bahtiar: kartu status AMAN/WASPADA/BAHAYA + sensor + aktuator --}}
@php $s = $latest->status ?? 'AMAN'; @endphp
<div id="status-card" class="status-{{ $s }} rounded shadow p-5 text-white font-bold text-2xl text-center
  {{ $s === 'BAHAYA' ? 'bg-red-600' : ($s === 'WASPADA' ? 'bg-yellow-500 text-slate-900' : 'bg-green-600') }}">
  <span id="status-text">{{ $s }}</span>
  <div class="text-sm font-normal" id="status-desc">
    {{ $s === 'BAHAYA' ? 'Hama ≤ 50 cm — buzzer & lonceng aktif' : ($s === 'WASPADA' ? 'Gerakan terdeteksi > 50 cm — LED berkedip' : 'Tidak ada gerakan — semua aktuator mati') }}
  </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-5 gap-3">
  <div class="bg-white rounded shadow p-3 text-center"><div class="text-xs">Gerakan PIR</div><div id="val-gerak" class="font-bold">{{ ($latest->gerakan ?? false) ? 'TERDETEKSI' : 'TENANG' }}</div></div>
  <div class="bg-white rounded shadow p-3 text-center"><div class="text-xs">Jarak (cm)</div><div id="val-jarak" class="font-bold font-mono">{{ $latest->jarak_cm ?? 'null' }}</div></div>
  <div class="bg-white rounded shadow p-3 text-center"><div class="text-xs">LED GPIO26</div><div id="val-led" class="font-bold">{{ $s === 'BAHAYA' ? 'ON' : ($s === 'WASPADA' ? 'BLINK' : 'OFF') }}</div></div>
  <div class="bg-white rounded shadow p-3 text-center"><div class="text-xs">Buzzer GPIO14</div><div id="val-alarm" class="font-bold">{{ $latest->alarm ?? 'OFF' }}</div></div>
  <div class="bg-white rounded shadow p-3 text-center"><div class="text-xs">Lonceng SG90</div><div id="val-lonceng" class="font-bold">{{ $latest->lonceng ?? 'OFF' }}</div></div>
</div>
