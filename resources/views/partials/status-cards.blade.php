{{-- Milik Bahtiar: kartu status AMAN/WASPADA/BAHAYA + parameter sensor/aktuator --}}
@php
  $s = $latest->status ?? 'AMAN';
  $desc = [
    'AMAN'    => 'Tidak ada gerakan — semua aktuator mati',
    'WASPADA' => 'Gerakan terdeteksi > 50 cm — LED berkedip',
    'BAHAYA'  => 'Hama ≤ 50 cm — buzzer & lonceng aktif',
  ][$s] ?? 'Menunggu data perangkat';
@endphp
<div id="status-card" class="panel hero p-5 flex items-center justify-between gap-4" data-status="{{ $s }}">
  <div>
    <div class="label mb-2">Status Ladang</div>
    <div class="flex items-center gap-3">
      <span class="dot" aria-hidden="true"></span>
      <span id="status-text">{{ $s }}</span>
    </div>
    <div id="status-desc" class="text-sm text-muted mt-2 font-normal">{{ $desc }}</div>
  </div>
  <div class="text-right shrink-0">
    <div class="label mb-2">Terakhir Update</div>
    <div id="status-time" class="font-mono text-sm">{{ $latest?->created_at?->format('H:i:s') ?? '—' }}</div>
    <div class="text-[10px] text-muted mt-1">polling 2 dtk</div>
  </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-5 gap-3">
  <div class="panel p-3">
    <div class="label mb-1.5">Gerakan PIR</div>
    <div id="val-gerak" class="font-mono font-semibold text-sm" data-state="{{ ($latest->gerakan ?? false) ? '1' : '0' }}">{{ ($latest->gerakan ?? false) ? 'TERDETEKSI' : 'TENANG' }}</div>
  </div>
  <div class="panel p-3">
    <div class="label mb-1.5">Jarak</div>
    <div id="val-jarak" class="font-mono font-semibold text-sm" data-near="{{ ($latest->jarak_cm !== null && $latest->jarak_cm <= 50) ? '1' : '0' }}">{{ $latest->jarak_cm ?? 'null' }}{{ isset($latest->jarak_cm) ? ' cm' : '' }}</div>
  </div>
  <div class="panel p-3">
    <div class="label mb-1.5">LED</div>
    <div id="val-led" class="font-mono font-semibold text-sm">{{ $s === 'BAHAYA' ? 'ON' : ($s === 'WASPADA' ? 'BLINK' : 'OFF') }}</div>
  </div>
  <div class="panel p-3">
    <div class="label mb-1.5">Buzzer</div>
    <div id="val-alarm" class="font-mono font-semibold text-sm" data-state="{{ $latest->alarm ?? 'OFF' }}">{{ $latest->alarm ?? 'OFF' }}</div>
  </div>
  <div class="panel p-3">
    <div class="label mb-1.5">Lonceng</div>
    <div id="val-lonceng" class="font-mono font-semibold text-sm" data-state="{{ $latest->lonceng ?? 'OFF' }}">{{ $latest->lonceng ?? 'OFF' }}</div>
  </div>
</div>
