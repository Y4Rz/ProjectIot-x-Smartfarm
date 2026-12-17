{{-- Milik Bahtiar: toggle AUTO/MANUAL + saklar buzzer/LED/lonceng --}}
<div class="panel p-4 flex flex-col md:col-span-2 min-w-0">
  <div class="flex items-baseline justify-between">
    <h2 class="label">Panel Kontrol</h2>
    <span class="text-[10px] text-muted font-mono">pertanian/hama/kontrol</span>
  </div>

  <div class="mt-4">
    <div class="label mb-2">Mode Kerja</div>
    <div class="grid grid-cols-2 gap-2">
      <button data-mode="AUTO" class="btn btn-mode">AUTO</button>
      <button data-mode="MANUAL" class="btn btn-mode">MANUAL</button>
    </div>
  </div>

  <div class="h-px bg-line my-4"></div>

  <div class="label mb-2">Aktuator</div>
  <div class="space-y-2">
    <div class="flex items-center gap-2">
      <span class="text-sm w-16 shrink-0">Buzzer</span>
      <button data-device="buzzer" data-state="ON" class="btn btn-sm btn-act btn-on-buzzer flex-1">ON</button>
      <button data-device="buzzer" data-state="OFF" class="btn btn-sm btn-act btn-off flex-1">OFF</button>
    </div>
    <div class="flex items-center gap-2">
      <span class="text-sm w-16 shrink-0">LED</span>
      <button data-device="led" data-state="ON" class="btn btn-sm btn-act btn-on-led flex-1">ON</button>
      <button data-device="led" data-state="OFF" class="btn btn-sm btn-act btn-off flex-1">OFF</button>
    </div>
    <div class="flex items-center gap-2">
      <span class="text-sm w-16 shrink-0">Lonceng</span>
      <button data-device="lonceng" data-state="ON" class="btn btn-sm btn-act btn-on-lonceng flex-1">ON</button>
      <button data-device="lonceng" data-state="OFF" class="btn btn-sm btn-act btn-off flex-1">OFF</button>
    </div>
  </div>

  <div class="mt-auto pt-4">
    <div id="control-msg" class="text-xs text-muted font-mono min-h-[16px]"></div>
    <p class="text-[11px] text-muted mt-2">Perintah aktuator otomatis memindahkan ESP32 ke mode MANUAL.</p>
  </div>
</div>
