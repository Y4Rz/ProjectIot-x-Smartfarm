{{-- Milik Bahtiar: tabel riwayat deteksi + kontrol --}}
<div class="bg-white rounded shadow p-4">
  <h2 class="font-bold mb-2">📋 Riwayat Deteksi (sensor_logs)</h2>
  <div class="overflow-x-auto">
  <table class="w-full text-sm" id="tabel-history">
    <thead><tr class="bg-slate-100"><th>Waktu</th><th>Gerakan</th><th>Jarak</th><th>Status</th><th>Alarm</th><th>Lonceng</th><th>Mode</th></tr></thead>
    <tbody>
      @foreach($history as $h)
      <tr class="border-t"><td>{{ $h->created_at }}</td><td>{{ $h->gerakan ? 'ya' : 'tidak' }}</td><td class="font-mono">{{ $h->jarak_cm ?? 'null' }}</td><td>{{ $h->status }}</td><td>{{ $h->alarm }}</td><td>{{ $h->lonceng }}</td><td>{{ $h->mode }}</td></tr>
      @endforeach
    </tbody>
  </table>
  </div>
</div>
<div class="bg-white rounded shadow p-4">
  <h2 class="font-bold mb-2">🕹️ Riwayat Kontrol (control_logs)</h2>
  <table class="w-full text-sm">
    <thead><tr class="bg-slate-100"><th>Waktu</th><th>Action</th><th>Value</th><th>Status</th></tr></thead>
    <tbody>
      @foreach($controls as $c)
      <tr class="border-t"><td>{{ $c->created_at }}</td><td>{{ $c->action }}</td><td>{{ $c->value }}</td><td>{{ $c->status }}</td></tr>
      @endforeach
    </tbody>
  </table>
</div>
