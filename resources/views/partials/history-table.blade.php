{{-- Milik Bahtiar: tabel riwayat deteksi + kontrol --}}
<div class="grid md:grid-cols-2 gap-5">
  <div class="panel p-4 min-w-0">
    <div class="flex items-baseline justify-between mb-3">
      <h2 class="label">Riwayat Deteksi</h2>
      <span class="text-[10px] text-muted font-mono">sensor_logs</span>
    </div>
    <div class="overflow-x-auto">
      <table class="tbl" id="tabel-history">
        <thead><tr><th>Waktu</th><th>Gerakan</th><th>Jarak</th><th>Status</th><th>Alarm</th><th>Lonceng</th><th>Mode</th></tr></thead>
        <tbody>
          @foreach($history as $h)
          <tr>
            <td class="font-mono text-xs text-muted">{{ $h->created_at->format('H:i:s') }}</td>
            <td>{{ $h->gerakan ? 'ya' : 'tidak' }}</td>
            <td class="font-mono">{{ $h->jarak_cm ?? 'null' }}</td>
            <td><span class="badge badge-{{ $h->status }}">{{ $h->status }}</span></td>
            <td><span class="badge badge-{{ $h->alarm }}">{{ $h->alarm }}</span></td>
            <td><span class="badge badge-{{ $h->lonceng }}">{{ $h->lonceng }}</span></td>
            <td><span class="badge badge-{{ $h->mode }}">{{ $h->mode }}</span></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  <div class="panel p-4 min-w-0">
    <div class="flex items-baseline justify-between mb-3">
      <h2 class="label">Riwayat Kontrol</h2>
      <span class="text-[10px] text-muted font-mono">control_logs</span>
    </div>
    <table class="tbl">
      <thead><tr><th>Waktu</th><th>Action</th><th>Value</th><th>Status</th></tr></thead>
      <tbody>
        @foreach($controls as $c)
        <tr>
          <td class="font-mono text-xs text-muted">{{ $c->created_at->format('H:i:s') }}</td>
          <td class="font-mono">{{ $c->action }}</td>
          <td class="font-mono">{{ $c->value }}</td>
          <td><span class="badge {{ $c->status === 'ok' ? 'badge-AMAN' : 'badge-OFF' }}">{{ $c->status }}</span></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
